<?php

class Hero {
    public $namaHero;
    protected $health;
    protected $jurus;

    public static $jumlah_Hero = 0;
    public function __construct ($namaHero, $jurus, $health) {
        $this -> namaHero = $namaHero;
        $this -> health = $health;
        $this -> jurus = $jurus;

        self::$jumlah_Hero++;

        echo "Hero {$this->namaHero} berhasil dibuat. <br>";
    }

    public function __destruct(){
        echo "Objek Hero {$this->namaHero} telah dihapus. <br>";
    }
    
    public function gunakanJurus(){
        echo $this->namaHero . ($this->health) . " gunakan jurus " . $this->jurus. "<br>";
    }

    public function tampilkanData(){
        echo "Nama Hero: " . $this->namaHero . "<br>";
        echo "Health: " . $this->health . "<br>";
        echo "Jurus: " . $this->jurus . "<br>";
    }

    public static function getjumlah_Hero(){
        return self::$jumlah_Hero;
    }
}

class Hero1 extends Hero {
    public function tampilkaninfoHero1(){
        echo "<b>Informasi Hero1</b><br>";
        echo "Nama Hero: " . $this->namaHero . "<br>";
        echo "Health: " . $this->health . "<br>";
        echo "Jurus: " . $this->jurus . "<br>";

        $this->gunakanJurus();
    }
}

$Johnson = new Hero1 ("Johnson", "Tabrak", 100);
$Hero2 = new Hero ("Melissa", "Santet", 100);
$Hero3 = new Hero ("Yu Zhong", "Naga", 100);

echo "<hr>";

$Johnson->tampilkaninfoHero1();

echo "<hr>";

$Johnson->gunakanJurus();
$Hero2->gunakanJurus();
$Hero3->gunakanJurus();

echo "Nama Hero1: " . $Johnson->namaHero . "<br>";
echo "<hr>";
echo "Total Hero yang berhasil dibuat: " . Hero::getjumlah_Hero(). "hero. <br>";
echo "<hr>";

unset ($Johnson);
if (isset($Johnson)) {
    echo "Objek masih ada di memori. <br>";
} else {
    echo "Objek Hero sudah tidak ada di memori. <br>";
}
?>