<?php

class Universidad
{
    public $Nombre;
    public $Facultades = [];

    public function MostrarUniversidad(){
        echo 'Nombre: '.$this->Nombre .  '<br>';

        foreach ($this->Facultades as $facu) {
            echo $facu->Nombre. '<br>';
            echo $facu->Decano. '<br>';
            echo $facu->Direccion. '<br>';
            foreach ($facu->Carreras as $carre) {
                echo $carre->Nombre. '<br>';
                echo $carre->Duracion. '<br>';
                foreach ($carre->Alumnos as $alumn ) {
                    echo $alumn->Nombre. '<br>';
                    echo $alumn->Apellido. '<br>';
                    echo $alumn->Legajo. '<br>';
                    echo $alumn->Email. '<br>';
                }
            }
        }
      
    }
}
