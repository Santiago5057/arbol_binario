<?php

class Nodo {
    public $valor;
    public $izq;
    public $der;

    public function __construct($valor) {
        $this->valor = $valor;
        $this->izq = null;
        $this->der = null;
    }
}


class ArbolBinario {
    public $raiz;

    public function __construct() {
        $this->raiz = null;
    }

    public function insertar($valor) {
        $this->raiz = $this->insertarNodo($this->raiz, $valor);
    }

    private function insertarNodo($nodo, $valor) {
        if ($nodo === null) {
            return new Nodo($valor);
        }

        if ($valor < $nodo->valor) {
            $nodo->izq = $this->insertarNodo($nodo->izq, $valor);
        } else {
            $nodo->der = $this->insertarNodo($nodo->der, $valor);
        }

        return $nodo;
    }

    public function inOrden($nodo) {
        if ($nodo !== null) {
            $this->inOrden($nodo->izq);
            echo $nodo->valor . " ";
            $this->inOrden($nodo->der);
        }
    }

    public function preOrden($nodo) {
        if ($nodo !== null) {
            echo $nodo->valor . " ";
            $this->preOrden($nodo->izq);
            $this->preOrden($nodo->der);
        }
    }

    public function postOrden($nodo) {
        if ($nodo !== null) {
            $this->postOrden($nodo->izq);
            $this->postOrden($nodo->der);
            echo $nodo->valor . " ";
        }
    }
}

$arbol = new ArbolBinario();

$arbol->insertar(50);
$arbol->insertar(30);
$arbol->insertar(70);
$arbol->insertar(20);
$arbol->insertar(40);
$arbol->insertar(60);
$arbol->insertar(80);

echo "Recorrido INORDEN: ";
$arbol->inOrden($arbol->raiz);

echo "\nRecorrido PREORDEN: ";
$arbol->preOrden($arbol->raiz);

echo "\nRecorrido POSTORDEN: ";
$arbol->postOrden($arbol->raiz);

?>
