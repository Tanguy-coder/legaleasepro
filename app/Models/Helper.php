<?php

use Carbon\Carbon;

function diffAnnees($date_creation,$duree_conservation)
{
$dateCreation = $date_creation;

$dureeConservation = $duree_conservation;

return  $dateCreation->copy()->addYears($dureeConservation);

}

function type($number)
{
    return $number == '1' ? 'cash' : ($number == 2 ? 'Mobile' : 'Chèque');
}
