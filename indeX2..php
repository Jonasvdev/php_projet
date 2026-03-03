
 <?php
 
 // VERIFIER QUE LIMAGE BIEN RECUEIL ET QUEL TYPE DIMAGE
 if(isset($_FILES['monfichier']) && $_FILES['monfichier']['error']== 0) {

           // VARIABLE 
            $error =  1 ;
 
         // Testons si le fichier n'est pas trop gros
         if($_FILES['monfichier']['size'] <= 3000000) {
 
            // Testons si l'extension est autorisée
            $infosfichier = pathinfo($_FILES['monfichier']['name']);
            $extension_upload = $infosfichier['extension'];
            $extensions_autorisees = array('jpg', 'jpeg', 'gif', 'png');
            if(in_array($extension_upload, $extensions_autorisees)) {
 
               // On peut valider le fichier et le stocker définitivement

               $address = 'upload/'.time().rand().rand().'.'.$extensions_autorisees . basename($_FILES['monfichier']['name']);
               move_uploaded_file($_FILES['monfichier']['tmp_name'], $address);
               $error = 0;
               echo "L'envoi a bien été effectué !";


            }
         } else {
            echo "Le fichier est trop gros !";
         } 
      }


 ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hébergeur d'Images gratuit</title>
    <link rel="stylesheet" href="/style.css">
</head>

<style>
    #image {
        max-width: 100px;
        margin-top: 20px;
        border: 2px solid #ccc;
        border-radius: 8px;
    }

    #presentation-picture {
        text-align: center;
        margin-bottom: 20px;
    }
</style>
<body>

                            <h1>Formulaire</h1>
    <div class="container">
        <header>
            <h1>📸 Hébergeur d'Images</h1>

            // INTEGRATION DU CODE PHP
            <?php
                if(isset($error) && $error === 0) {

                    echo'<div id="presentation-picture">< img src="'.$address.'" id=image > 
                    
                        input type="text" value="http://localhost/'.$address.'> </div>';

                    echo '<div class="success-message">Image téléchargée avec succès !</div>';
                    echo '<div class="uploaded-image"><img src="' . htmlspecialchars($address) . '" alt="Image téléchargée"></div>';

                } elseif (isset($error) && $error === 1) {
                    echo '<div class="error-message">Votre image ne peut être envoyée, vérifiez son extension et sa taille 3M\'image. Veuillez réessayer.</div>';
                }

            ?>
            <p class="subtitle">Téléchargez et partagez vos images gratuitement</p>
        </header>

        <main>
            <section class="upload-section">
                <div class="upload-area" id="uploadArea">
                    <div class="upload-icon">📤</div>
                    <h2>Glissez-déposez votre image ici</h2>
                    <p>ou</p>
                    <label for="fileInput" class="upload-btn">Choisir une image</label>
                    <input type="file" id="fileInput" accept="image/*" hidden>
                
                </div>

                <div class="upload-progress hidden" id="uploadProgress">
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressFill"></div>    
                    </div>
                
                </div>

                    <img id="uploadedImage" src="" alt="Image téléchargée">
                    <div class="result-actions">
                        <input type="text" id="imageUrl" readonly>
                        <button class="copy-btn" id="copyBtn">Copier le lien</button>
                        <button class="new-upload-btn" id="newUploadBtn">Nouvelle image</button>
                    </div>
                </div>
            </section>

            <section class="gallery-section">
                <h2>Galerie récente</h2>
                <div class="gallery" id="gallery">
                    <div class="loading">Chargement des images...</div>
                </div>
            </section>
        </main>

     
    </div>

    <div class="modal hidden" id="imageModal">
        <div class="modal-content">
            <span class="close-modal" id="closeModal">&times;</span>
            <img id="modalImage" src="" alt="">
            <div class="modal-info">
                <input type="text" id="modalUrl" readonly>
                <button class="copy-btn" id="modalCopyBtn">Copier le lien</button>
            </div>
        </div>
    </div>


           <footer>
            <p>Hébergeur d'images gratuit -&copy; Tous droits réservés</p>
        </footer>
</body>
</html>







 













</body>
</html>