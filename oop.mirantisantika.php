<?php
echo " miranti santika"
?>

<?php


class Person {

    public $firstName;
    public $lastName;

    function sayHello($name){
        return "Hello $name, nama saya $this->firstName $this->lastName <br>";
    }

    function sayGoodBye($name){
        return "Good Bye $name, dari $this->firstName $this->lastName <br>";
    }
}


class Car {

    public $name;
    public $brand;

    function startEngine(){
        return "Mobil $this->name ($this->brand) mesin dinyalakan <br>";
    }

    function stopEngine(){
        return "Mobil $this->name ($this->brand) mesin dimatikan <br>";
    }
}


/* ======================
   OBJECT PERSON
====================== */

$eko = new Person();
$eko->firstName = "Eko";
$eko->lastName = "Eko";

$joko = new Person();
$joko->firstName = "Joko";
$joko->lastName = "Nugroho";

$budi = new Person();
$budi->firstName = "Budi";
$budi->lastName = "Nugraha";


echo "<h2>Class Person</h2>";

echo $eko->sayHello("Joko");
echo $joko->sayHello("Budi");
echo $budi->sayGoodBye("Eko");


/* ======================
   OBJECT CAR
====================== */

$avanza = new Car();
$avanza->name = "Avanza";
$avanza->brand = "Toyota";

$almaz = new Car();
$almaz->name = "Almaz";
$almaz->brand = "Wuling";

$mobilio = new Car();
$mobilio->name = "Mobilio";
$mobilio->brand = "Honda";


echo "<h2>Class Car</h2>";

echo $avanza->startEngine();
echo $avanza->stopEngine();

echo $almaz->startEngine();
echo $almaz->stopEngine();

echo $mobilio->startEngine();
echo $mobilio->stopEngine();

?>