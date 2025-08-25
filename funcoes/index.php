<?php
// --- Funções de cálculo dos impostos ---

function calcularICMS($valor) {
    $aliquota = 0.18; // 18%
    return $valor * $aliquota;
}

function calcularIPI($valor) {
    $aliquota = 0.10; // 10%
    return $valor * $aliquota;
}

function calcularISS($valor) {
    $aliquota = 0.05; // 5%
    return $valor * $aliquota;
}

function calcularPISCOFINSLucroReal($valor) {
    $aliquota = 0.0925; // 1,65% + 7,6%
    return $valor * $aliquota;
}

function calcularPISCOFINSLucroPresumido($valor) {
    $aliquota = 0.0365; // 0,65% + 3%
    return $valor * $aliquota;
}

// --- Função principal ---
function calcularImpostos($nome, $valor, $tipo, $regime) {
    $totalImpostos = 0;
    $detalhes = [];

    if ($tipo === "produto") {
        $icms = calcularICMS($valor);
        $ipi = calcularIPI($valor);
        $detalhes['ICMS'] = $icms;
        $detalhes['IPI'] = $ipi;
        $totalImpostos += $icms + $ipi;
    } elseif ($tipo === "servico") {
        $iss = calcularISS($valor);
        $detalhes['ISS'] = $iss;
        $totalImpostos += $iss;
    }

    
    if ($regime === "lucro_real") {
        $pisCofins = calcularPISCOFINSLucroReal($valor);
        $detalhes['PIS/COFINS (Lucro Real)'] = $pisCofins;
    } elseif ($regime === "lucro_presumido") {
        $pisCofins = calcularPISCOFINSLucroPresumido($valor);
        $detalhes['PIS/COFINS (Lucro Presumido)'] = $pisCofins;
    } else {
        $pisCofins = 0;
    }

    $totalImpostos += $pisCofins;

    return [
        "nome" => $nome,
        "valor" => $valor,
        "tipo" => $tipo,
        "regime" => $regime,
        "detalhes" => $detalhes,
        "total_impostos" => $totalImpostos,
        "valor_final" => $valor + $totalImpostos
    ];
}


$produto = calcularImpostos("Notebook", 3000, "produto", "lucro_real");
$servico = calcularImpostos("Consultoria", 2000, "servico", "lucro_presumido");

echo "<pre>";
print_r($produto);
print_r($servico);
echo "</pre>";
?>
