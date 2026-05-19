<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</html>
<body>
    <?php
        $prom = "ahoj svete";
        print $prom. '<br>';
        echo $prom;

        #dat typ

        print '<br><h1>Datové typy</h1><br>cele cisla';
        $x = 5;
        var_dump( $x );

        print '<br>retezce';
        $x = 'ahoj';
        var_dump( $x );

        print '<br>des cisla';
        $x = 1.1;
        var_dump( $x );

        print '<br>pravdivost';
        $x = true;
        var_dump( $x );

        print '<br>objekty';
        $x = false;
        var_dump( $x );

        #num
        #casting
        
        $a = 5;             //integer
        $b = 3.14;          //float
        $c = 'hello';       //string
        $d = true;          //boolean
        $e = null;          //null

        $a = (string)$a;          
        $b = (string)$b;        
        $c = (string)$c;      
        $d = (string)$d;       
        $e = (string)$e;

        //pouziti var_dump pro overeni typu po pretypovani
        echo 'int na string '.var_dump(value: $a).'<br>';
        echo 'float na string '.var_dump(value: $b).'<br>';
        echo 'string na string '.var_dump(value: $c).'<br>';
        echo 'boolean na string '.var_dump(value: $d).'<br>';
        echo 'null na string '.var_dump(value: $e).'<br>';

        #math
        #constants
        #operatory
        #if/else/elseif
        echo '<br><h1>Podminky</h1><br>';
        $x = 10;
        if ( $x==10 ) {
            echo $x.' je pravda<br>';
        } else {
            echo $x. ' je nepravda<br>';
        }

        #switch
        #loop
        #functions
        #arrays
        #regex
        
        

    ?>
</body>
