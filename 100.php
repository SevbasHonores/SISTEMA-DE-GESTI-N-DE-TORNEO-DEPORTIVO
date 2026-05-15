<?php
header('Content-Type: text/html; charset=utf-8');

// ==========================================
// 1. DATOS DE ENTRADA (10 equipos, 2 grupos)
// ==========================================
$grupos = [
    "A" => [
        ["nombre" => "Halcones", "ciudad" => "Lima", "jugadores" => 
        [["nombre"=>"Ana", "edad"=>22, "posicion"=>"Delantera"], ["nombre"=>"Carlos", "edad"=>19, "posicion"=>"Medio"], ["nombre"=>"Luis", "edad"=>25, "posicion"=>"Defensa"]]],
        ["nombre" => "Tigres",   "ciudad" => "Cusco",  "jugadores" => 
        [["nombre"=>"Maria", "edad"=>24, "posicion"=>"Arquera"], ["nombre"=>"Jorge", "edad"=>20, "posicion"=>"Medio"], ["nombre"=>"Pedro", "edad"=>23, "posicion"=>"Delantero"]]],
        ["nombre" => "Leones",   "ciudad" => "Arequipa","jugadores" => 
        [["nombre"=>"Sofia", "edad"=>21, "posicion"=>"Defensa"], ["nombre"=>"Diego", "edad"=>26, "posicion"=>"Medio"], ["nombre"=>"Raul", "edad"=>18, "posicion"=>"Delantero"]]],
        ["nombre" => "Aguilas",  "ciudad" => "Trujillo","jugadores" => 
        [["nombre"=>"Lucia", "edad"=>23, "posicion"=>"Arquera"], ["nombre"=>"Andres","edad"=>22, "posicion"=>"Medio"], ["nombre"=>"Miguel","edad"=>24, "posicion"=>"Defensa"]]],
        ["nombre" => "Toros",    "ciudad" => "Piura",  "jugadores" => 
        [["nombre"=>"Elena", "edad"=>20, "posicion"=>"Delantera"], ["nombre"=>"Jose", "edad"=>27, "posicion"=>"Medio"], ["nombre"=>"Oscar", "edad"=>19, "posicion"=>"Defensa"]]]
    ],
    "B" => [
        ["nombre" => "Lobos",    "ciudad" => "Chiclayo","jugadores" => 
        [["nombre"=>"Rosa", "edad"=>25, "posicion"=>"Arquera"], ["nombre"=>"Marco", "edad"=>21, "posicion"=>"Medio"], ["nombre"=>"Juan", "edad"=>23, "posicion"=>"Delantero"]]],
        ["nombre" => "Pumas",    "ciudad" => "Iquitos", "jugadores" => 
        [["nombre"=>"Carmen","edad"=>19, "posicion"=>"Defensa"], ["nombre"=>"Luis", "edad"=>24, "posicion"=>"Medio"], ["nombre"=>"Pedro", "edad"=>22, "posicion"=>"Delantero"]]],
        ["nombre" => "Cobras",   "ciudad" => "Tacna",   "jugadores" => 
        [["nombre"=>"Diana", "edad"=>26, "posicion"=>"Medio"], ["nombre"=>"Carlos","edad"=>20, "posicion"=>"Defensa"], ["nombre"=>"Raul", "edad"=>18, "posicion"=>"Arquera"]]],
        ["nombre" => "Panteras", "ciudad" => "Huancayo","jugadores" => 
        [["nombre"=>"Sandra","edad"=>23, "posicion"=>"Delantera"], ["nombre"=>"Javier","edad"=>25, "posicion"=>"Medio"], ["nombre"=>"Miguel","edad"=>21, "posicion"=>"Defensa"]]],
        ["nombre" => "Condores", "ciudad" => "Ayacucho","jugadores" => 
        [["nombre"=>"Valeria","edad"=>22, "posicion"=>"Arquera"], ["nombre"=>"Esteban","edad"=>19, "posicion"=>"Medio"], ["nombre"=>"Tomas", "edad"=>24, "posicion"=>"Delantero"]]]
    ]
];

// Inicializar tablas de posiciones vacías
$tablaA = []; $tablaB = [];
foreach ($grupos["A"] as $eq) $tablaA[] = ["equipo"=>$eq["nombre"], "PG"=>0, "PE"=>0, "PP"=>0, "GF"=>0, "GC"=>0, "DG"=>0, "PTS"=>0];
foreach ($grupos["B"] as $eq) $tablaB[] = ["equipo"=>$eq["nombre"], "PG"=>0, "PE"=>0, "PP"=>0, "GF"=>0, "GC"=>0, "DG"=>0, "PTS"=>0];

// ==========================================
// 2. FUNCIONES OBLIGATORIAS
// ==========================================
function simularPartido($nombreA, $nombreB, &$tabla, $idxA, $idxB) {
    $gfA = rand(0, 5);
    $gfB = rand(0, 5);
    
    $pA = 0; $pB = 0;
    switch (true) {
        case ($gfA > $gfB): $pA = 3; break;
        case ($gfA < $gfB): $pB = 3; break;
        default:            $pA = 1; $pB = 1; break;
    }

    $tabla[$idxA]["GF"] += $gfA; $tabla[$idxA]["GC"] += $gfB; $tabla[$idxA]["PTS"] += $pA;
    $tabla[$idxB]["GF"] += $gfB; $tabla[$idxB]["GC"] += $gfA; $tabla[$idxB]["PTS"] += $pB;

    if ($gfA > $gfB) { $tabla[$idxA]["PG"]++; $tabla[$idxB]["PP"]++; }
    elseif ($gfA < $gfB) { $tabla[$idxB]["PG"]++; $tabla[$idxA]["PP"]++; }
    else { $tabla[$idxA]["PE"]++; $tabla[$idxB]["PE"]++; }

    return "$nombreA $gfA - $gfB $nombreB";
}

function calcularDG(&$tabla) {
    foreach ($tabla as &$t) $t["DG"] = $t["GF"] - $t["GC"];
}

function ordenarTabla(&$tabla) {
    usort($tabla, function($a, $b) {
        if ($a["PTS"] === $b["PTS"]) return $b["DG"] - $a["DG"];
        return $b["PTS"] - $a["PTS"];
    });
}

function calcularEstadisticasEquipo($equipo) {
    $edades = array_column($equipo["jugadores"], "edad");
    $minEdad = min($edades);
    $maxEdad = max($edades);
    $promEdad = array_sum($edades) / count($edades);

    $jovNombre = $vieNombre = "";
    foreach ($equipo["jugadores"] as $j) {
        if ($j["edad"] == $minEdad) $jovNombre = $j["nombre"];
        if ($j["edad"] == $maxEdad) $vieNombre = $j["nombre"];
    }

    return "Jugador más joven: $jovNombre ($minEdad años)<br>Jugador más viejo: $vieNombre ($maxEdad años)<br>Promedio de edad: " . number_format($promEdad, 1) . " años";
}

$calendario = [
    [[0,1], [2,3], [4]],
    [[0,2], [3,4], [1]],
    [[0,3], [1,4], [2]],
    [[0,4], [1,2], [3]],
    [[1,3], [2,4], [0]]
];

// ==========================================
// 3. FLUJO PRINCIPAL CON HTML
// ==========================================

echo "<html><head><meta charset='UTF-8'><style>
body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
h1 { color: #333; border-bottom: 3px solid #007bff; padding-bottom: 10px; }
h2 { color: #007bff; margin-top: 30px; }
.seccion { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.equipo { margin: 10px 0; padding: 10px; background: #f8f9fa; border-left: 4px solid #007bff; }
.partido { margin: 5px 0; padding: 8px; background: #e9ecef; }
.descansa { color: #dc3545; font-weight: bold; }
.tabla { width: 100%; border-collapse: collapse; margin: 15px 0; }
.tabla th, .tabla td { border: 1px solid #ddd; padding: 10px; text-align: center; }
.tabla th { background: #007bff; color: white; }
.tabla tr:nth-child(even) { background: #f2f2f2; }
.estadisticas { background: #fff3cd; padding: 10px; margin: 10px 0; border-radius: 5px; }
.campeon { background: #ffd700; padding: 20px; text-align: center; font-size: 24px; font-weight: bold; border-radius: 10px; margin: 20px 0; }
</style></head><body>";

// A) Mostrar equipos y jugadores
echo "<h1>1. EQUIPOS POR GRUPOS</h1>";
foreach ($grupos as $g => $equipos) {
    echo "<div class='seccion'><h2>GRUPO $g</h2>";
    foreach ($equipos as $eq) {
        echo "<div class='equipo'><strong>{$eq['nombre']}</strong> ({$eq['ciudad']})<br>";
        echo "Jugadores: ";
        foreach ($eq["jugadores"] as $j) {
            echo "{$j['nombre']} ({$j['posicion']}), ";
        }
        echo "</div>";
    }
    echo "</div>";
}

// B) Simular Fase de Grupos
echo "<h1>2. FASE DE GRUPOS</h1>";
foreach (["A" => &$tablaA, "B" => &$tablaB] as $g => &$tabla) {
    echo "<div class='seccion'><h2>GRUPO $g</h2>";
    for ($f = 0; $f < 5; $f++) {
        echo "<div style='margin: 15px 0; padding: 10px; background: #e3f2fd; border-radius: 5px;'>";
        echo "<strong>Fecha " . ($f + 1) . "</strong><br>";
        echo "<span class='descansa'>⚽ Descansa: " . $grupos[$g][$calendario[$f][2][0]]["nombre"] . "</span><br>";
        foreach ($calendario[$f] as $partido) {
            if (count($partido) == 2) {
                echo "<div class='partido'>" . simularPartido($grupos[$g][$partido[0]]["nombre"], $grupos[$g][$partido[1]]["nombre"], $tabla, $partido[0], $partido[1]) . "</div>";
            }
        }
        echo "</div>";
    }
    echo "</div>";
}

calcularDG($tablaA); ordenarTabla($tablaA);
calcularDG($tablaB); ordenarTabla($tablaB);

// C) Mostrar Tablas de Posiciones
echo "<h1>3. TABLA DE POSICIONES</h1>";
foreach (["A" => $tablaA, "B" => $tablaB] as $g => $t) {
    echo "<div class='seccion'><h2>GRUPO $g</h2>";
    echo "<table class='tabla'><tr><th>EQUIPO</th><th>PG</th><th>PE</th><th>PP</th><th>GF</th><th>GC</th><th>DG</th><th>PTNS</th></tr>";
    foreach ($t as $row) {
        echo "<tr><td>{$row['equipo']}</td><td>{$row['PG']}</td><td>{$row['PE']}</td><td>{$row['PP']}</td><td>{$row['GF']}</td><td>{$row['GC']}</td><td>{$row['DG']}</td><td>{$row['PTS']}</td></tr>";
    }
    echo "</table></div>";
}

// D) Estadísticas Individuales
echo "<h1>4. ESTADÍSTICAS INDIVIDUALES</h1>";
foreach ($grupos as $g => $equipos) {
    echo "<div class='seccion'><h2>GRUPO $g</h2>";
    foreach ($equipos as $eq) {
        echo "<div class='estadisticas'><strong>[{$eq['nombre']}]</strong><br>" . calcularEstadisticasEquipo($eq) . "</div>";
    }
    echo "</div>";
}

// E) Eliminatorias
echo "<h1>5. ELIMINATORIAS</h1>";
$top4A = array_slice($tablaA, 0, 4);
$top4B = array_slice($tablaB, 0, 4);

function simularEliminatoria($eq1, $eq2, $fase) {
    $g1 = rand(0, 5); $g2 = rand(0, 5);
    while ($g1 == $g2) { $g1 = rand(0, 5); $g2 = rand(0, 5); }
    $ganador = ($g1 > $g2) ? $eq1["equipo"] : $eq2["equipo"];
    echo "<div class='partido'><strong>$fase</strong>: {$eq1['equipo']} $g1 - $g2 {$eq2['equipo']}<br>✅ Clasifica: <strong>$ganador</strong></div>";
    return ["equipo" => $ganador];
}

echo "<div class='seccion'><h2>CUARTOS DE FINAL</h2>";
$q1 = simularEliminatoria($top4A[0], $top4A[3], "QF1 (1° vs 4°)");
$q2 = simularEliminatoria($top4A[1], $top4A[2], "QF2 (2° vs 3°)");
$q3 = simularEliminatoria($top4B[0], $top4B[3], "QF3 (1° vs 4°)");
$q4 = simularEliminatoria($top4B[1], $top4B[2], "QF4 (2° vs 3°)");
echo "</div>";

echo "<div class='seccion'><h2>SEMIFINALES</h2>";
$s1 = simularEliminatoria($q1, $q2, "SF1");
$s2 = simularEliminatoria($q3, $q4, "SF2");
echo "</div>";

echo "<div class='seccion'><h2>FINAL</h2>";
$campeon = simularEliminatoria($s1, $s2, "FINAL");
echo "</div>";

echo "<div class='campeon'>🏆 ¡EL CAMPEÓN ES: " . $campeon["equipo"] . "! 🏆</div>";

echo "</body></html>";
?>