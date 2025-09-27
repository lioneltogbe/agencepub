<div class="data-table">
    <!-- Formulaire d'ajout de média -->
    <div class="media-form">
        <h3>Ajouter un nouveau média</h3>
        <form action="upload_media.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="article_id">Article associé:</label>
                <select name="article_id" id="article_id" required>
                    <option value="">Sélectionner un article</option>
                    <!-- Options chargées dynamiquement depuis la base -->
                </select>
            </div>
            
            <div class="form-group">
                <label for="media_type">Type de média:</label>
                <select name="media_type" id="media_type" required>
                    <option value="image">Image</option>
                    <option value="video">Vidéo</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="media_file">Fichier:</label>
                <input type="file" name="media_file" id="media_file" required accept="image/*,video/*">
            </div>
            
            <div class="form-group">
                <label for="legende">Légende:</label>
                <textarea name="legende" id="legende" rows="2"></textarea>
            </div>
            
            <div class="form-group">
                <label for="ordre_affichage">Ordre d'affichage:</label>
                <input type="number" name="ordre_affichage" id="ordre_affichage" min="0" value="0">
            </div>
            
            <button type="submit" class="btn-primary">Ajouter le média</button>
        </form>
    </div>

    <!-- Liste des médias existants -->
    <div class="media-list">
        <h3>Médias existants</h3>
        <table>
            <thead>
                <tr>
                    <th>Prévisualisation</th>
                    <th>Article</th>
                    <th>Type</th>
                    <th>Légende</th>
                    <th>Ordre</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Données chargées dynamiquement depuis la base -->
                <tr>
                    <td><img src="chemin/vers/image.jpg" alt="Preview" class="media-preview"></td>
                    <td>Titre de l'article</td>
                    <td><span class="badge badge-image">Image</span></td>
                    <td>Description de l'image</td>
                    <td>1</td>
                    <td>10/09/2023</td>
                    <td>
                        <button class="btn-edit">✏️</button>
                        <button class="btn-delete">🗑️</button>
                    </td>
                </tr>
                <tr>
                    <td>
                        <video class="media-preview" controls>
                            <source src="chemin/vers/video.mp4" type="video/mp4">
                        </video>
                    </td>
                    <td>Autre article</td>
                    <td><span class="badge badge-video">Vidéo</span></td>
                    <td>Description de la vidéo</td>
                    <td>2</td>
                    <td>11/09/2023</td>
                    <td>
                        <button class="btn-edit">✏️</button>
                        <button class="btn-delete">🗑️</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<style>
.data-table {
    display: flex;
    gap: 20px;
    justify-content: space-between;
    margin: 20px 0;
}

.data-table > div {
    flex: 1;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    padding: 15px;
}

.media-form h3, .media-list h3 {
    margin-top: 0;
    color: #333;
    border-bottom: 2px solid #4361ee;
    padding-bottom: 10px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
}

.form-group select, 
.form-group input, 
.form-group textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.btn-primary {
    background: #4361ee;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 4px;
    cursor: pointer;
}

.media-preview {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 4px;
}

.badge {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 12px;
}

.badge-image {
    background: #4caf50;
    color: white;
}

.badge-video {
    background: #ff9800;
    color: white;
}

.btn-edit, .btn-delete {
    border: none;
    background: none;
    cursor: pointer;
    font-size: 16px;
}

.btn-edit:hover {
    color: #4361ee;
}

.btn-delete:hover {
    color: #f44336;
}

/* Responsive */
@media (max-width: 768px) {
    .data-table {
        flex-direction: column;
    }
}
</style>