<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<?= $this->include("layout/css"); // načtení css?>
<style>.carousel-control-prev{
left: -150px;
}
.carousel-control-next{
right: -150px;

}
body{
    background-color: rgb(85, 126, 23);
}
.carousel-indicators{
bottom: -50px;

}</style>
</head>
<body>
<?= $this->include("layout/navbar"); // načtení navbaru?> 
<div class= "container">
<?= $this->renderSection("content"); //obsah stránky ?> 
</div>
<?= $this->include("layout/js"); // načtení java script?> 
</body>
</html>
