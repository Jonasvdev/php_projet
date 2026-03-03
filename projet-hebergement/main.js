import { supabase } from './supabase.js';

const uploadArea = document.getElementById('uploadArea');
const fileInput = document.getElementById('fileInput');
const uploadProgress = document.getElementById('uploadProgress');
const uploadResult = document.getElementById('uploadResult');
const progressFill = document.getElementById('progressFill');
const progressText = document.getElementById('progressText');
const uploadedImage = document.getElementById('uploadedImage');
const imageUrl = document.getElementById('imageUrl');
const copyBtn = document.getElementById('copyBtn');
const newUploadBtn = document.getElementById('newUploadBtn');
const gallery = document.getElementById('gallery');
const imageModal = document.getElementById('imageModal');
const closeModal = document.getElementById('closeModal');
const modalImage = document.getElementById('modalImage');
const modalUrl = document.getElementById('modalUrl');
const modalCopyBtn = document.getElementById('modalCopyBtn');

const BUCKET_NAME = 'images';
const MAX_FILE_SIZE = 10 * 1024 * 1024;

async function initializeBucket() {
    const { data: buckets } = await supabase.storage.listBuckets();
    const bucketExists = buckets?.some(bucket => bucket.name === BUCKET_NAME);

    if (!bucketExists) {
        await supabase.storage.createBucket(BUCKET_NAME, {
            public: true,
            fileSizeLimit: MAX_FILE_SIZE
        });
    }
}

uploadArea.addEventListener('click', () => fileInput.click());

fileInput.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (file) handleFile(file);
});

uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.classList.add('drag-over');
});

uploadArea.addEventListener('dragleave', () => {
    uploadArea.classList.remove('drag-over');
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        handleFile(file);
    }
});

async function handleFile(file) {
    if (!file.type.startsWith('image/')) {
        alert('Veuillez sélectionner une image valide');
        return;
    }

    if (file.size > MAX_FILE_SIZE) {
        alert('Le fichier est trop volumineux (max 10MB)');
        return;
    }

    uploadArea.classList.add('hidden');
    uploadProgress.classList.remove('hidden');

    try {
        await initializeBucket();

        const fileExt = file.name.split('.').pop();
        const fileName = `${Date.now()}-${Math.random().toString(36).substring(7)}.${fileExt}`;
        const filePath = fileName;

        progressFill.style.width = '30%';

        const { data: uploadData, error: uploadError } = await supabase.storage
            .from(BUCKET_NAME)
            .upload(filePath, file);

        if (uploadError) throw uploadError;

        progressFill.style.width = '70%';

        const { data: publicUrlData } = supabase.storage
            .from(BUCKET_NAME)
            .getPublicUrl(filePath);

        const publicUrl = publicUrlData.publicUrl;

        progressFill.style.width = '90%';

        const { error: dbError } = await supabase
            .from('images')
            .insert({
                filename: file.name,
                file_path: filePath,
                file_size: file.size,
                mime_type: file.type
            });

        if (dbError) throw dbError;

        progressFill.style.width = '100%';
        progressText.textContent = 'Téléchargement terminé!';

        setTimeout(() => {
            uploadProgress.classList.add('hidden');
            uploadResult.classList.remove('hidden');
            uploadedImage.src = publicUrl;
            imageUrl.value = publicUrl;
            progressFill.style.width = '0%';
            loadGallery();
        }, 500);

    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors du téléchargement: ' + error.message);
        resetUpload();
    }
}

copyBtn.addEventListener('click', () => {
    imageUrl.select();
    navigator.clipboard.writeText(imageUrl.value);
    copyBtn.textContent = 'Copié!';
    setTimeout(() => {
        copyBtn.textContent = 'Copier le lien';
    }, 2000);
});

newUploadBtn.addEventListener('click', resetUpload);

function resetUpload() {
    uploadResult.classList.add('hidden');
    uploadProgress.classList.add('hidden');
    uploadArea.classList.remove('hidden');
    fileInput.value = '';
}

async function loadGallery() {
    try {
        const { data: images, error } = await supabase
            .from('images')
            .select('*')
            .order('created_at', { ascending: false })
            .limit(12);

        if (error) throw error;

        if (!images || images.length === 0) {
            gallery.innerHTML = '<div class="loading">Aucune image pour le moment</div>';
            return;
        }

        gallery.innerHTML = '';

        for (const image of images) {
            const { data: publicUrlData } = supabase.storage
                .from(BUCKET_NAME)
                .getPublicUrl(image.file_path);

            const item = document.createElement('div');
            item.className = 'gallery-item';
            item.innerHTML = `
                <img src="${publicUrlData.publicUrl}" alt="${image.filename}">
                <div class="gallery-item-overlay">
                    <div>${image.filename}</div>
                    <div>${(image.file_size / 1024).toFixed(0)} KB</div>
                    <div>${image.views || 0} vues</div>
                </div>
            `;

            item.addEventListener('click', () => openModal(publicUrlData.publicUrl, image.id));
            gallery.appendChild(item);
        }
    } catch (error) {
        console.error('Erreur de chargement:', error);
        gallery.innerHTML = '<div class="loading">Erreur de chargement</div>';
    }
}

function openModal(url, imageId) {
    modalImage.src = url;
    modalUrl.value = url;
    imageModal.classList.remove('hidden');

    incrementViews(imageId);
}

closeModal.addEventListener('click', () => {
    imageModal.classList.add('hidden');
});

imageModal.addEventListener('click', (e) => {
    if (e.target === imageModal) {
        imageModal.classList.add('hidden');
    }
});

modalCopyBtn.addEventListener('click', () => {
    modalUrl.select();
    navigator.clipboard.writeText(modalUrl.value);
    modalCopyBtn.textContent = 'Copié!';
    setTimeout(() => {
        modalCopyBtn.textContent = 'Copier le lien';
    }, 2000);
});

async function incrementViews(imageId) {
    try {
        const { data } = await supabase
            .from('images')
            .select('views')
            .eq('id', imageId)
            .maybeSingle();

        if (data) {
            await supabase
                .from('images')
                .update({ views: (data.views || 0) + 1 })
                .eq('id', imageId);
        }
    } catch (error) {
        console.error('Erreur views:', error);
    }
}

loadGallery();
