<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=h3, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <form action="index.php?action=update&id=<?=$CurrentProd['id']?>" method="post" enctype="multipart/form-data">
        <fieldset>
            <legend>Edite Produit</legend>
            <p>New Nom <input type="text" name="newNom" value="<?= $CurrentProd['nom'] ?>"></p>
            <p>New daet d'experation <input type="date" name="newDate" value="<?= $CurrentProd['date_exp'] ?>"></p>
            <p>Old Image 
                <img src="<?= $CurrentProd['img'] ?>"  id="oldImg">
                <input type="text" hidden  name='oldImg' value="<?= $CurrentProd['img'] ?>">
            </p>
            <p>New image <input type="file" name="newImg"></p>
            <p>
                <button type="button" id='annuler'><a href="index.php?action=show" >Annuler</a></button>
                <input type="submit" value="Update">
            </p>
        </fieldset>
    </form>
</body>
</html>