<?php

require_once 'modelo/alumno.php';
require_once 'modelo/carrera.php';
require_once 'modelo/facultad.php';
require_once 'modelo/universidad.php';

$a=new Alumno();
$a->Nombre = 'TITO ';

$a1=new Alumno();
$a1->Nombre = 'Fito ';

$a2=new Alumno();
$a2->Nombre = 'MAIRA ';

$a3=new Alumno();
$a3->Nombre = 'MARTA ';

$a4=new Alumno();
$a4->Nombre = 'TITO ';

$a5=new Alumno();
$a5->Nombre = 'Fito ';

$a6=new Alumno();
$a6->Nombre = 'MAIRA ';

$a7=new Alumno();
$a7->Nombre = 'MARTA ';

$c=new Carrera();
$c->Nombre = 'LENGUA ';
$c->Duracion= '55';
$c->Alumnos[] = $a6;
$c->Alumnos[] = $a7;

$c1=new Carrera();
$c1->Nombre = 'HISTORIA ';
$c1->Duracion= '55';
$c1->Alumnos[] = $a;
$c1->Alumnos[] = $a1;

$c2=new Carrera();
$c2->Nombre = 'ABOGACIA ';
$c2->Duracion= '55';
$c2->Alumnos[] = $a2;
$c1->Alumnos[] = $a3;

$c3=new Carrera();
$c3->Nombre = 'MEDICO ';
$c3->Duracion= '55';
$c3->Alumnos[] = $a4;
$c3->Alumnos[] = $a5;

$f=new Facultad();
$f->Nombre = 'TOYAMA ';
$f->Decano= 'Torrez';
$f->Direccion = 'XXXX';
$f->Carreras[] = $c;
$f->Carreras[] = $c1;


$f1=new Facultad();
$f1->Nombre = 'CHACHA ';
$f1->Decano= 'Broll';
$f1->Direccion = 'XXXX';
$f1->Carreras[] = $c2;
$f1->Carreras[] = $c3;

$u=new Universidad();
$u->Nombre = 'GORO';
$u->Facultades[] =  $f;
$u->Facultades[] =  $f1;


$u->MostrarUniversidad();