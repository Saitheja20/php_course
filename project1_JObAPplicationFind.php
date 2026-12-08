<?php

//the project they asked for this we have a list of people's information with name and age
//*1- we want to count the number of adults (+18 years old) and children
//2- we want to make a list of people between 22 to 30 who can apply for our job opening


$people = [
    ['name' => 'Joseph', 'age' => 25],
    ['name' => 'Sarah', 'age' => 5],
    ['name' => 'Anne', 'age' => 18],
    ['name' => 'Pratham', 'age' => 23],
    ['name' => 'Simon', 'age' => 30],
    ['name' => 'Amir', 'age' => 28],
    ['name' => 'Sabrina', 'age' => 22],
    ['name' => 'Rana', 'age' => 24],
    ['name' => 'Meet', 'age' => 21],
    ['name' => 'Vitto', 'age' => 24],
    ['name' => 'Rachel', 'age' => 9],
    ['name' => 'Tom', 'age' => 3],
];


$adult = 0;
$children = 0;
$jobEligible = [];
foreach($people as $persons){
if($persons['age']>19){
  $adult++;
}else if($persons['age']<18){
  $children++;
}

if($persons['age'] >=22 && $persons['age'] <=30){
  $jobEligible[] = $persons;
}


}

echo "the total Adults = $adult \n";
echo "The total children = $children \n";
print_r($jobEligible);

?>
