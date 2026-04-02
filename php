<?php
// 
function sumarRecursos(int $a, int $b): int{
 return $a + $b;
} 
echo sumarRecursos(7,3); //10

//
function tieneMasRecursos(int $a, int $b): bool{
    return $a > $b ;
}
if (tieneMasRecursos(2,6)) {
    echo "true";
}else{
    echo "false"; 
 }   

 // 
 function lineaMayor(int $a, int $b): int {
    if (tieneMasRecursos($a, $b)) {
        return $a;
    } else {
        return $b;
    }
}

//
function existeLineaConRecursos(int[] $lineasDeProduccion, int $cantidad): bool {
    foreach ($lineasDeProduccion as $linea) {
        if ($linea === $cantidad) {
            return true;
        }
    }
    return false;
}    

//
function lineaMaxima(int[] $lineasDeProduccion): int {
    $max = $lineasDeProduccion[0];

    foreach ($lineasDeProduccion as $linea) {
        $max = lineaMayor($max, $linea);
    }

    return $max;
}
 
//
function totalDeRecursos(int[] $lineasDeProduccion): int {
    $total = 0;

    foreach ($lineasDeProduccion as $linea) {
        $total = sumarRecursos($total, $linea);
    }

    return $total;
}

//
function produccionEnParalelo(int $cantidad, int $lineasDeProduccion): int {
    $resultado = 0;

    for ($i = 0; $i < $lineasDeProduccion; $i++) {
        $resultado = sumarRecursos($resultado, $cantidad);
    }

    return $resultado;
}

//
function produccionReplicada(int $base, int $nivel): int {
    $resultado = 1;

    for ($i = 0; $i < $nivel; $i++) {
        $resultado = produccionEnParalelo($resultado, $base);
    }

    return $resultado;
}

//
function lineasEnCrecimiento(int[] $lineasDeProduccion): int[] {
    $resultado = [];
    $resultado[] = $lineasDeProduccion[0];

    for ($i = 1; $i < count($lineasDeProduccion); $i++) {
        if (tieneMasRecursos($lineasDeProduccion[$i], $lineasDeProduccion[$i - 1])) {
            $resultado[] = $lineasDeProduccion[$i];
        }
    }

    return $resultado;
}

// ejercicio 2 
// se podria decir que la funcion produccionEnParalelo simula una multiplicación mediante sumas repetidas, utilizando un bucle y la función sumarRecursos.
// en cambio la funcion produccionReplicada  simula una potenciación mediante multiplicaciones repetidas, utilizando un bucle y reutilizando la función produccionEnParalelo.
// 2.1) lo que tienen en comun es que repiten una operación varias veces usando un bucle y reutilizan funciones previamente definidas.
// la diferencia es mientras uno repite sumas para simular una multiplicacion, el otro repite multiplicaciones para simular una potenciacion. 
// 2.2) si, se puede generalizar porque una operación se puede construir repitiendo otra.

// ejercicio 3 
//3.1) las funciones de orden superior usa otras funciones para ser mas flexibles y reutilizables, mayormente se utilizan cuando son funciones muy repetitivas.
//3.2)
function procesarEnCadena(int $x, int $ciclos, callable $proceso, int $valorInicial): int {
    $resultado = $valorInicial;

    for ($i = 0; $i < $ciclos; $i++) {
        $resultado = $proceso($resultado, $x);
    }

    return $resultado;
}
//3.3) produccion en paralelo 
function produccionEnParaleloHOF(int $cantidad, int $lineasDeProduccion): int {
    return procesarEnCadena(
        $cantidad,
        $lineasDeProduccion,
        function($resultado, $x) {
            return sumarRecursos($resultado, $x);
        },
        0
    );
}
// produccion replicada 
function produccionReplicadaHOF(int $base, int $nivel): int {
    return procesarEnCadena(
        $base,
        $nivel,
        function($resultado, $x) {
            return produccionEnParalelo($resultado, $x);
        },
        1
    );
}


?>
