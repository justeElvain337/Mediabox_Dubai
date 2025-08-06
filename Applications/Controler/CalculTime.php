
                               
<?php
/*---------------------------------------------------------------*/
/*
    Titre : Calcul le temps restant ou le temps écoulé                                                                  
                                                                                                                          
    URL   : https://phpsources.net/code_s.php?id=457
    Auteur           : IlbeeNetwork                                                                                       
    Date édition     : 09 Sept 2008                                                                                       
    Date mise à jour : 28 Aout 2019                                                                                      
    Rapport de la maj:                                                                                                    
    - fonctionnement du code vérifié                                                                                    
*/
/*---------------------------------------------------------------*/

    function Date_ConvertSqlTab($date_sql) {
        $jour = substr($date_sql, 8, 2);
        $mois = substr($date_sql, 5, 2);
        $annee = substr($date_sql, 0, 4);
        $heure = substr($date_sql, 11, 2);
        $minute = substr($date_sql, 14, 2);
        $seconde = substr($date_sql, 17, 2);
        
        $key = array('year', 'month', 'day', 'hour', 'minute', 'seconde');
        $value = array($annee, $mois, $jour, $heure, $minute, $seconde);
        
        $tab_retour = array_combine($key, $value);
        
        return $tab_retour;
    }

    function AuPluriel($chiffre) {
        if($chiffre>1) {
            return 's';
        };
    }

    function TimeToJourJ($date_sql) {
    $tab_date = Date_ConvertSqlTab($date_sql);
    $mkt_jourj = mktime($tab_date['hour'],
                    $tab_date['minute'],
                    $tab_date['seconde'],
                    $tab_date['month'],
                    $tab_date['day'],
                    $tab_date['year']);

    $mkt_now = time();
    
    $diff = $mkt_jourj - $mkt_now;
    
    $unjour = 3600 * 24;
    
    if($diff>=$unjour) {
        // EN JOUR
        $calcul = $diff / $unjour;
        return '<strong>'.ceil($calcul).' Day'.AuPluriel($calcul).
' ago</strong>.';

    } elseif($diff<$unjour && $diff>=0 && $diff>=3600) {
        // EN HEURE
        $calcul = $diff / 3600;
        return ' <strong>'.ceil($calcul).' hour'.AuPluriel($calcul).
' ago</strong>.';

    } elseif($diff<$unjour && $diff>=0 && $diff<3600) {
        // EN MINUTES
        $calcul = $diff / 60;
        return '<strong>'.ceil($calcul).' minute'.AuPluriel($calcul).
' ago</strong>.';

    } elseif($diff<0 && abs($diff)<3600) {
        // DEPUIS EN MINUTES
        $calcul = abs($diff) / 60;
        return '<strong>'.ceil($calcul).' minute'.AuPluriel($calcul).
' ago</strong>.';

    } elseif($diff<0 && abs($diff)<=3600) {
        // DEPUIS EN HEURES
        $calcul = abs($diff) / 3600;
        return '<strong>'.ceil($calcul).' hour'.AuPluriel($calcul).
' ago</strong>.';        

    } else {
        // DEPUIS EN JOUR
        $calcul = abs($diff) / $unjour;
        return '<strong>'.ceil($calcul).' day'.AuPluriel($calcul).
' ago</strong>.';

    };
}
?>

