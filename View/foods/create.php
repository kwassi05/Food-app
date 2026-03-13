<h2>Ajouter un plat</h2>

<form method="POST" action="/foods/store">
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" required>

    <label for="categorie">Catégorie</label>
    <select id="categorie" name="categorie" required>
        <option value="">-- Choisir --</option>
        <option value="burger">Burger</option>
        <option value="pizza">Pizza</option>
        <option value="salade">Salade</option>
        <option value="dessert">Dessert</option>
        <option value="boisson">Boisson</option>
        <option value="viande">Viande</option>
        <option value="resistance">Résistance</option>
    </select>

    <label for="prix">Prix</label>
    <input type="number" id="prix" name="prix" step="0.01" min="0.01" required>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="5"></textarea>

    <button type="submit" class="btn">Enregistrer</button>
</form>
