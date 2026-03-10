<?php
class AB
{
    // adattagok
    private $host = "localhost";
    private $fNev = "root";
    private $jelszo = "";
    private $abNev = "magyarkartya";
    private $kapcsolat;

    // konstruktor
    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->kapcsolat = new mysqli(
                $this->host,
                $this->fNev,
                $this->jelszo,
                $this->abNev
            );
            $this->kapcsolat->set_charset("utf8");
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                "Adatbázis kapcsolódási hiba történt: " .
                    $e->getMessage()
            );
        }
    }

    public function kapcsolatLezar()
    {
        $this->kapcsolat->close();
    }

    // tagfüggvények
    public function oszlopBeolvas($oszlop, $tabla)
    {
        $sql = "SELECT $oszlop FROM $tabla";
        return $this->kapcsolat->query($sql);
    }

    public function oszlopBeolvas2($oszlop1, $oszlop2, $tabla)
    {
        $sql = "SELECT $oszlop1, $oszlop2 FROM $tabla";
        return $this->kapcsolat->query($sql);
    }

    public function megjelenit($matrix)
    {
        while ($sor = $matrix->fetch_row()) {
            echo "<p>$sor[0]</p>";
            echo "<img src='forras/$sor[1]' alt='$sor[1]'>";
        }
    }

    public function megjelenitTobb($matrix)
    {
        while ($sor = $matrix->fetch_row()) {
            echo "<tr>";
            echo "<td>$sor[0]</td>";
            echo "<td><img src='forras/$sor[1]' alt='$sor[1]'></td>";
            echo "</tr>";
        }
        echo "</table>";
    }

    public function meret($tabla)
    {
        $sql = "SELECT * FROM $tabla";
        return $this->kapcsolat->query($sql)->num_rows;
    }

    public function feltoltes()
    {
        $formaMeret = $this->meret("forma");
        $szinMeret = $this->meret("szin");

        for ($i = 1; $i <= $formaMeret; $i++) {
            for ($j = 1; $j <= $szinMeret; $j++) {
                try {
                    $stmt = $this->kapcsolat->prepare(
                        "INSERT INTO kartya (formaAzon, szinAzon) VALUES (?, ?)"
                    );
                    $formaAzon = $i;
                    $szinAzon = $j;
                    $stmt->bind_param("ii", $formaAzon, $szinAzon);
                    $stmt->execute();
                    $stmt->close();
                } catch (Throwable $th) {
                    echo "Hiba történt a feltöltés során: " . $th->getMessage() . "<br>";
                }
            }
        }
    }
    public function tombbeAlakit($matrix){
        return $matrix->fetch_all(MYSQLI_ASSOC);
    }
}
