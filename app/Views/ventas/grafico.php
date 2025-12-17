        <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h2 class="mt-4"><?= esc($titulo) ?></h2>

                <div class="row mb-3 justify-content-center">
                    <div class="col-md-3">
                        <select id="rangoDias" class="form-select">
                            <option value="7">Últimos 7 días</option>
                            <option value="15">Últimos 15 días</option>
                            <option value="30">Últimos 30 días</option>
                        </select>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col>
                        <div class="card mb-4 shadow-sm">
                            <div class="card-body">
                                <div class="ratio ratio-16x9">
                                    <canvas id="ventasChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                 <table class="table table-bordered table-sm mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Total Vendido (S/)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($ventas)): ?>
                                        <?php foreach ($ventas as $v): ?>
                                            <tr>
                                                <td><?= esc($v['fecha']) ?></td>
                                                <td>S/ <?= number_format($v['total'], 2) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="2" class="text-center">
                                                No hay ventas
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                
                    <div class="card mb-4">  </div>
                <a href="<?= base_url('ventas') ?>" class="btn btn-dark mb-3">
                    Regresar
                </a>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
    let chart;

    function cargarGrafico(dias) {

        fetch(`<?= base_url('ventas/datosGrafico') ?>/${dias}`){
            .then(res => res.json())
            .then(res => {

                const ctx = document.getElementById('ventasChart');

                if (chart) {
                    chart.destroy();
                }

                chart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: res.labels,
                        datasets: [{
                            label: 'Ventas (S/)',
                            data: res.data,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });

            });
        }
    }

    cargarGrafico(7);

    document.getElementById('rangoDias')
        .addEventListener('change', function () {
            cargarGrafico(this.value);
        });
    </script>

