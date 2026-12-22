<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Products</title>
    <link rel="stylesheet" href="public/style.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" />
</head>
<body>
    <nav>
        <div><a href="ajouterProd.php" id="add">Ajouter</a></div>
    </nav>
    <h3>Les Produits</h3>
    <table>
        <tbody>
            <?php foreach($products as $prod){ ?>
                <?php 
                $bg = "green";
                $logo = '<i class="fa-regular fa-circle-check"></i>';
                if($prod['days_rest']<=90 && $prod['days_rest']>0) {
                    $bg = "rgb(255 229 0 / 75%)";
                    $logo = '<i class="fa-solid fa-triangle-exclamation"></i>';
                }
                else if($prod['days_rest']<=0){
                    $bg = "red";
                    $logo = '<i class="fa-regular fa-circle-xmark"></i>';
                }
                ?>
                <tr>
                    <td class='logo' style="color:<?= $bg?>; border-right: 2px solid grey;"><?= $logo ?></td>
                    <td id="imageProduit" style='border-right: 2px solid grey;'><img src="<?= $prod['img'] ?>" id='prdImg'></td>
                    <td  style='border-right: 2px solid grey;' ><?= $prod['nom'] ?></td>
                    <td  style='border-right: 2px solid grey;' ><?= $prod['date_exp'] ?></td>
                    <td  style='border-right: 2px solid grey;' ><?php echo ($prod['days_rest']<=0)?"Expire":$prod['days_rest']; ?></td>
                    <td>
                        <button id="delete"><a href="<?='index.php?action=delete&id='.$prod['id'] ?>" ><i class="fa-solid fa-trash"></i></a></button>
                        <button id="edit"><a href="<?='index.php?action=edit&id='.$prod['id'] ?>"><i class="fa-solid fa-wrench"></i></a></button>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>