<?php
session_start();
echo "<h1>Jeu du Morpion</h1>";
if (!isset($_SESSION['grille']) || ( isset($_GET['recomencer']) && $_GET['recomencer'] ==1 )) {
    $grille=[
        [1,2,3],
        [4,5,6],
        [7,8,9]
    ];
    $_SESSION['grille']=$grille;
    $_SESSION['tours']=1;

} else {
    $grille=$_SESSION['grille'];
    $tours=$_SESSION['tours']+=1;

 }


    function creerGrille($position,$joueur) {
        $grille=$_SESSION['grille'];
        if ($_GET['id']!='X' && $_GET['id']!='O') {

        $position_case=1;
        for ($i=0; $i<3 ; $i++) { 
            for ($j=0; $j<3 ; $j++) { 
            if ( $grille[$i][$j]!='X' && $grille[$i][$j]!='O' ) {

                if ($position_case==$position) {
                    //echo 'cest la position '.$position;
                    //echo 'ligne '.($i+1).' col '.($j+1);
                    $grille[$i][$j]=$joueur;

                    $_SESSION['grille'][$i][$j]=$joueur;
                 
                    } 
            } 
          
            $position_case++; 

            }
         
        }
        return $grille;

           # code...
        } else {
             echo " <h3 style='color:red' > Cette case est plaine  </h3>";
             return $grille;
        }
        
    }







    function afficherGrille($grille) {
        echo "<table>";
            foreach ($grille as $ligne) {
            echo "<tr>";
                foreach ($ligne as $cellule) {
                    echo "<td> <a href='/?id=$cellule'> <button> " . $cellule . " </button> </a> </td>";
                }   
            echo "</tr>";
            }
        echo "</table>";
    }
   



 
    function verifierGagnant($grille) {
        // Vérifier les lignes et les colonnes
        for ($i = 0; $i < 3; $i++) {
            if ($grille[$i][0] != ' ' && $grille[$i][0] == $grille[$i][1] &&
            $grille[$i][1] == $grille[$i][2]) {
            return $grille[$i][0];
            }
            if ($grille[0][$i] != ' ' && $grille[0][$i] == $grille[1][$i] &&
            $grille[1][$i] == $grille[2][$i]) {
            return $grille[0][$i];
            }
        }
        // Vérifier les diagonales
        if ($grille[0][0] != ' ' && $grille[0][0] == $grille[1][1] &&
            $grille[1][1] == $grille[2][2]) {
            return $grille[0][0];
        }

        if ($grille[0][2] != ' ' && $grille[0][2] == $grille[1][1] &&
            $grille[1][1] == $grille[2][0]) {
            return $grille[0][2];
        }

        // Vérifier s'il y a match nul
        foreach ($grille as $ligne) {
            if (in_array(' ', $ligne)) {
                return null; // Le jeu n'est pas terminé
            }
        }
        return 'Nul';
    }


   
   
    $message="Recomencer";
    if ($_SERVER['REQUEST_METHOD']=='GET') {

        // print_r($_SESSION['tours']);

        if ($tours%2==0) {
            $joueur='O';
        } else {
            $joueur='X';
        }
        
        $grille = creerGrille($_GET['id'],$joueur);
        echo "<br>";
        afficherGrille($grille);
        $resultat = verifierGagnant($grille);
        if ($resultat === null) {
        
           // echo "<p>Le jeu n'est pas terminé.</p>";
        } elseif ($resultat === 'Nul') {
           // afficherGrille($grille);
           // echo "<p>Match nul !</p>";
        } else {
            echo " <h3 style='color:green; font-size:20px' > Le joueur $resultat a gagné !  </h3>";
           
            unset($_SESSION['grille']);
            unset($_SESSION['tours']);
            // $grille=$_SESSION['grille'];
            // $grille = creerGrille("","O");
            // afficherGrille($grille);
            $message="Rejouer";
        }    
        # code...
    }

   

?>
