    <?php
    $x = 2.5;
    $y = 7;
    $som = $x + $y;
    /* var_dump(get_defined_functions()); */
    $notes = [17, 5, 19, 20, 12, 8, 3, 14.5];
    $cartes = array(
        "As" => 1,
        "Dous" => 2,
        "Tris" => 3,
        "Quatro" => 4,
        "Chinka" => 5,
        "six" => 6,
        "Sept" => 7,
        "huit" => 8,
        "neuf" => 9,
        "Dix" => 10,
        "Valet" => 11,
        "Dame" => 12,
        "Roi" => 13,
    );
    $birthdayTimestamp = mktime(10,50,25,7,2,1982);
    var_dump(getdate($birthdayTimestamp));

    function sommeOld() {
        $som = 0;
        for($i=0; $i<func_num_args(); $i++) {
            $som+=func_get_arg($i);
        }
        echo "</br>$som</br>"; 
    }
    function somme(...$args): int {
        var_dump($args);
        $som = 0;
        foreach($args as $arg) {
            $som+=$arg;
        }
        echo "</br>$som</br>"; 
        return $som;
    }
    function prod(int $x, int $y,int &$produit):void {
        $produit = $x * $y;
    }
    $produit = 0;
    prod($x,$y,$produit);
    echo "$produit<br>";
    ?>