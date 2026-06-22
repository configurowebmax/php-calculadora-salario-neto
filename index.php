<?php
/**
 * Calculadora de Salario Neto
 * Calcula el salario neto a partir del bruto, aplicando deducciones por país
 */
header('Content-Type: text/html; charset=utf-8');

$salarioBruto = '';
$pais = $_POST['pais'] ?? 'CO';
$resultado = null;

// Configuración de deducciones por país
$paises = [
    'CO' => [
        'nombre' => '🇨🇴 Colombia',
        'moneda' => 'COP',
        'simbolo' => '$',
        'deducciones' => [
            ['nombre' => 'Salud (EPS)', 'porcentaje' => 4.0, 'tipo' => 'fijo'],
            ['nombre' => 'Pensión (AFP)', 'porcentaje' => 4.0, 'tipo' => 'fijo'],
            ['nombre' => 'Fondo de Solidaridad Pensional', 'porcentaje' => 1.0, 'tipo' => 'condicional', 'desde' => 4000000],
        ],
        'nota' => 'Aplica para empleados con contrato laboral. El Fondo de Solidaridad aplica desde 4 SMLMV (~$5.2M COP en 2026).',
    ],
    'MX' => [
        'nombre' => '🇲🇽 México',
        'moneda' => 'MXN',
        'simbolo' => '$',
        'deducciones' => [
            ['nombre' => 'IMSS (cuota obrera)', 'porcentaje' => 2.775, 'tipo' => 'fijo'],
            ['nombre' => 'ISR (estimado tasa media)', 'porcentaje' => 15.0, 'tipo' => 'fijo'],
        ],
        'nota' => 'El ISR real varía según tabla de ingresos del SAT. Este es un estimado para rango medio. Consulta tu recibo de nómina para el cálculo exacto.',
    ],
    'SV' => [
        'nombre' => '🇸🇻 El Salvador',
        'moneda' => 'USD',
        'simbolo' => '$',
        'deducciones' => [
            ['nombre' => 'ISSS (Seguro Social)', 'porcentaje' => 3.0, 'tipo' => 'fijo'],
            ['nombre' => 'AFP (Pensión)', 'porcentaje' => 7.25, 'tipo' => 'fijo'],
            ['nombre' => 'Renta (estimado tasa media)', 'porcentaje' => 10.0, 'tipo' => 'fijo'],
        ],
        'nota' => 'La renta real se calcula por tramos. Este es un estimado para ingresos medios.',
    ],
    'ES' => [
        'nombre' => '🇪🇸 España',
        'moneda' => 'EUR',
        'simbolo' => '€',
        'deducciones' => [
            ['nombre' => 'Contingencias comunes', 'porcentaje' => 4.7, 'tipo' => 'fijo'],
            ['nombre' => 'Desempleo', 'porcentaje' => 1.55, 'tipo' => 'fijo'],
            ['nombre' => 'Formación profesional', 'porcentaje' => 0.1, 'tipo' => 'fijo'],
            ['nombre' => 'IRPF (estimado tasa media)', 'porcentaje' => 15.0, 'tipo' => 'fijo'],
        ],
        'nota' => 'El IRPF varía según ingresos anuales y situación personal (tramos del 19% al 47%). Se usa un estimado del 15% para rango medio.',
    ],
    'AR' => [
        'nombre' => '🇦🇷 Argentina',
        'moneda' => 'ARS',
        'simbolo' => '$',
        'deducciones' => [
            ['nombre' => 'Jubilación (SIPA)', 'porcentaje' => 11.0, 'tipo' => 'fijo'],
            ['nombre' => 'Ley 19.032 (PAMI)', 'porcentaje' => 3.0, 'tipo' => 'fijo'],
            ['nombre' => 'Obra Social', 'porcentaje' => 3.0, 'tipo' => 'fijo'],
            ['nombre' => 'Ganancias (estimado)', 'porcentaje' => 10.0, 'tipo' => 'condicional', 'desde' => 500000],
        ],
        'nota' => 'El impuesto a las Ganancias aplica según el mínimo no imponible vigente. Estimado para salarios superiores a $500,000 ARS.',
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $salarioBruto = trim($_POST['salario'] ?? '');
    $pais = $_POST['pais'] ?? 'CO';

    if ($salarioBruto !== '' && isset($paises[$pais])) {
        $bruto = floatval(str_replace([',', '.'], ['', '.'], $salarioBruto));
        $config = $paises[$pais];
        $detalles = [];
        $totalDeducciones = 0;

        foreach ($config['deducciones'] as $d) {
            $aplica = true;
            if ($d['tipo'] === 'condicional' && $bruto < $d['desde']) {
                $aplica = false;
            }

            $monto = $aplica ? round($bruto * $d['porcentaje'] / 100, 2) : 0;
            $totalDeducciones += $monto;

            $detalles[] = [
                'nombre' => $d['nombre'],
                'porcentaje' => $d['porcentaje'],
                'monto' => $monto,
                'aplica' => $aplica,
            ];
        }

        $neto = $bruto - $totalDeducciones;
        $porcentajeRetencion = $bruto > 0 ? round(($totalDeducciones / $bruto) * 100, 1) : 0;

        $resultado = [
            'bruto' => $bruto,
            'neto' => $neto,
            'totalDeducciones' => $totalDeducciones,
            'porcentajeRetencion' => $porcentajeRetencion,
            'detalles' => $detalles,
            'config' => $config,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calculadora de Salario Neto Online | ConfiguroWeb</title>
<meta name="description" content="Calcula tu salario neto a partir del bruto con deducciones reales por país: Colombia, México, El Salvador, España y Argentina. Gratis.">
<meta name="keywords" content="calculadora salario neto, salario bruto a neto, deducciones nómina, salario colombia, salario mexico">
<meta property="og:type" content="website">
<meta property="og:title" content="Calculadora de Salario Neto Online">
<meta property="og:description" content="Calcula tu salario neto a partir del bruto con deducciones reales por país.">
<link rel="canonical" href="https://demoscweb.com/github/php-calculadora-salario-neto/">
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"WebApplication","name":"Calculadora Salario Neto","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"author":{"@type":"Person","name":"ConfiguroWeb","url":"https://configuroweb.com"}}
</script>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
  <h1>💼 Calculadora de Salario Neto</h1>
  <p class="subtitle">De bruto a neto con deducciones reales por país</p>
</header>
<main>
  <form method="POST">
    <label for="pais">País</label>
    <select name="pais" id="pais">
      <?php foreach ($paises as $cod => $p): ?>
      <option value="<?php echo $cod; ?>" <?php if($pais===$cod) echo 'selected'; ?>><?php echo $p['nombre']; ?></option>
      <?php endforeach; ?>
    </select>

    <label for="salario">Salario Bruto Mensual (<?php echo $paises[$pais]['simbolo'] ?? '$'; ?>)</label>
    <input type="number" name="salario" id="salario" step="0.01" min="0" value="<?php echo htmlspecialchars($salarioBruto); ?>" placeholder="Ej. 3000000" required>

    <button type="submit" class="btn-primary">💰 Calcular Salario Neto</button>
  </form>

  <?php if ($resultado): ?>
  <!-- Resultado principal -->
  <div class="resultado" style="margin-top:1.5rem">
    <span class="etiqueta">Salario Neto Mensual</span>
    <div class="valor"><?php echo $resultado['config']['simbolo']; ?><?php echo number_format($resultado['neto'], 2, ',', '.'); ?></div>
    <p style="margin-top:.3rem;opacity:.8">Retención total: <?php echo $resultado['porcentajeRetencion']; ?>%</p>
  </div>

  <!-- Desglose -->
  <div style="background:var(--surface);padding:1rem;border-radius:var(--radius);margin-top:1rem">
    <h3 style="font-size:.95rem;margin-bottom:.8rem">📋 Desglose de deducciones</h3>

    <!-- Salario bruto -->
    <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid var(--border);font-weight:600">
      <span>Salario Bruto</span>
      <span style="color:var(--text)"><?php echo $resultado['config']['simbolo']; ?><?php echo number_format($resultado['bruto'], 2, ',', '.'); ?></span>
    </div>

    <!-- Cada deducción -->
    <?php foreach ($resultado['detalles'] as $d): ?>
    <div style="display:flex;justify-content:space-between;padding:.4rem 0;border-bottom:1px solid var(--border);font-size:.9rem;<?php if(!$d['aplica']) echo 'opacity:.4;text-decoration:line-through;'; ?>">
      <span>
        <?php echo $d['aplica'] ? '🔴' : '⚪'; ?>
        <?php echo htmlspecialchars($d['nombre']); ?>
        <span style="color:var(--muted);font-size:.8rem">(<?php echo $d['porcentaje']; ?>%)</span>
      </span>
      <span style="color:#ef4444">-<?php echo $resultado['config']['simbolo']; ?><?php echo number_format($d['monto'], 2, ',', '.'); ?></span>
    </div>
    <?php endforeach; ?>

    <!-- Total deducciones -->
    <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid var(--border);font-size:.9rem;color:#f59e0b;font-weight:600">
      <span>Total Deducciones</span>
      <span>-<?php echo $resultado['config']['simbolo']; ?><?php echo number_format($resultado['totalDeducciones'], 2, ',', '.'); ?></span>
    </div>

    <!-- Neto -->
    <div style="display:flex;justify-content:space-between;padding:.6rem 0;font-weight:700;font-size:1.1rem;color:var(--success)">
      <span>💰 Salario Neto</span>
      <span><?php echo $resultado['config']['simbolo']; ?><?php echo number_format($resultado['neto'], 2, ',', '.'); ?></span>
    </div>
  </div>

  <!-- Nota del país -->
  <div style="background:var(--surface);padding:.8rem 1rem;border-radius:var(--radius);margin-top:.8rem;border-left:3px solid #f59e0b;font-size:.85rem;color:var(--muted)">
    ⚠️ <?php echo htmlspecialchars($resultado['config']['nota']); ?>
  </div>
  <?php endif; ?>

  <section class="info">
    <h2>¿Cómo se calcula?</h2>
    <p class="formula">Salario Neto = Salario Bruto − Σ Deducciones</p>
    <p>Las deducciones varían por país y pueden incluir: seguridad social, pensión, salud, impuesto sobre la renta y otros aportes obligatorios.</p>
    <p><strong>Países soportados:</strong> Colombia 🇨🇴, México 🇲🇽, El Salvador 🇸🇻, España 🇪🇸 y Argentina 🇦🇷.</p>
    <p style="color:var(--muted);font-size:.85rem">⚠️ Este cálculo es una <strong>estimación</strong>. El impuesto sobre la renta real se calcula con tablas progresivas. Consulta un contador para cálculos precisos.</p>
  </section>
</main>
<footer>
  <p>Desarrollado por <a href="https://configuroweb.com" target="_blank">ConfiguroWeb</a> ·
     <a href="https://appscweb.com/citas/" target="_blank">Sistema de Citas</a> ·
     <a href="https://appscweb.com/negocios/" target="_blank">Gestión de Negocios</a></p>
  <p>&copy; <?php echo date('Y'); ?> ConfiguroWeb</p>
</footer>
<script src="assets/script.js"></script>
</body>
</html>
