<footer class="py-4 bg-light mt-auto">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center justify-content-between small">
            <div class="text-muted">Copyright &copy; Amogos Corporate <?php echo date("Y") ?>

            </div>
            <div>
                <a href="#" target="_blank">Politicas Amogos </a>
                &middot;
                <a href="https://www.minecraft.net/es-es#" target="_blank">Go maicra &amp; Go Maincra </a>
            </div>
        </div>
    </div>
</footer>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
    crossorigin="anonymous"></script>
<script src="<?php echo base_url(); ?>/js/scripts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
    crossorigin="anonymous"></script>
<script src="<?php echo base_url(); ?>/js/datatables-simple-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>
    document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('modal-confirma');
    const btnConfirmar = document.getElementById('btn-confirmar');

    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const url = button.getAttribute('data-href');

        btnConfirmar.setAttribute('href', url);
    });

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    fetch("<?= base_url('ventas/datosGrafico') ?>")
        .then(response => response.json())
        .then(data => {

            const ctx = document.getElementById('ventasChart').getContext('2d');

            new Chart(ctx, {
                type: 'bar', // bar | line
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Ventas por día (S/)',
                        data: data.data,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

        });
});
</script>


</body>

</html>