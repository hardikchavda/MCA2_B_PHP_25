<html>

<head>
    <title>
        Arrays
    </title>
</head>

<body>
    <!-- Single Dimension Arrays, PHP => Index Arrays -->
    <!-- Arrays are also function.  -->

    <?php
    //  $data = array(0, 1, 2, 3, 4);

    $data = array("Hardik", 1, 'A', 3, 4.5,"Chavda");

    // Accessing Array data
    // echo $data[0];
    // echo "<br>";
    // echo $data[1];
    // echo "<br>";
    // echo $data[2];
    // echo "<br>";
    // echo $data[3];
    // echo "<br>";
    // echo $data[4];

    // // Built In Functions
    // //echo ($data); // To generate HTML Data
    // echo "<br>";
    // //print($data); // TO use in CMD Shell
    // echo "<br>";
    // echo "<pre>";
    // print_r($data); // to display array data
    // echo "<br>";
    // var_dump($data);
    // echo "<br>";
    // var_export($data);


    for ($size = 0; $size < count($data); $size++) {
        echo $size  . "=>" . $data[$size] . "<br>";
    }

    foreach ($data as $size => $val) {
        echo $size . "=>" . $val . "<br>";
    }



    ?>



</body>

</html>