
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ajouter Produit</title>
    <link rel="stylesheet" href="public/style.css">

</head>
<body>
    <form action="index.php?action=add" method="post" enctype="multipart/form-data" id='form-add'>
        <fieldset>
            <legend>Ajouter Produit</legend>
            <p>Nom de produit <input name="nomProd" type="text" placeholder="ex: Milk..."></p>
            <p>Date d'expiration <input name="dateExp" type="date" ></p>
            <p>L'image de Produit <br><input type="file" name="prdImg" ></p>
            <p>
                <button type="button" id='annuler'><a href="index.php?action=show" >Annuler</a></button>
                <input type="submit" value="Ajouter" name="ajouter">
            </p>
        </fieldset>
        
    </form>
</body>
</html>