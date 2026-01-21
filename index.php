    <?php 
    $Name = "Mark Jared C. Vidor";
    $Gender = "Male";
    $Age = 17;
    $School_ID = 100053;
    $Course = "TEC-VOC-ICT";
    $Section = "1-ICT-12";
    $Hobbies = "Gaming, Soccer/Football, D&D, Content Creation";
    $School_Add = "960 Aurora Blvd, Queztion City, Philippines 1109";
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PERSONAL INFORMATION</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body style="background-color: darkblue;" style="">
    <center><h1 style="color: white">PERSONAL INFORMATION PROFILE:</h1></center>
    <h2 style="color: white"> My Name is <i><?php print("$Name"); ?></i> </h2>
    <h3 style="color: white"> My Gender is <i><?php print("$Gender"); ?></i> </h3>
    <h3 style="color: white"> My Age is <i><?php print($Age); ?></i> years old </h3>
    <h3 style="color: white"> My School ID is <i>24-SHS-QC<?php print($School_ID); ?></i> </h3>
    <h3 style="color: white"> My Course is <i><?php print("$Course"); ?></i> </h3>
    <h3 style="color: white"> My Section is <i><?php print("$Section"); ?></i> </h3>
    <h3 style="color: white"> My Hobbies is <i><?php print("$Hobbies"); ?></i> </h3>
    <h3 style="color: white"> The School address <?php print("$School_Add"); ?></i> </h3>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>