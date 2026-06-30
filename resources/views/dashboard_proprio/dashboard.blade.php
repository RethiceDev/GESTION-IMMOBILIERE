<!DOCTYPE html>
<html lang="zxx">

<head>
    @include('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <!-- Navigation -->
    <nav class="nxl-navigation">
        @include('header')
        @include('menu_horizontal')
    </nav>

    <main class="nxl-container">
        <div class="nxl-content">

            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Dashboard</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item">Analytics</li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content row">

                <!-- Diagramme Circulaire -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h6 class="fw-bold mb-3">Répartition des biens</h6>
                            <div class="chart-container">
                                <canvas id="biensPieChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Bars Vue Globale -->
                <div class="col-md-6">
                    <div class="card stretch stretch-full">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Statistiques des biens</h5>
                        </div>

                        <div class="card-body custom-card-action p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <tbody>
                                        @php
                                            $total = $tous > 0 ? $tous : 1;
                                            $posterPercent = round(($poster / $total) * 100);
                                            $occuperPercent = round(($occuper / $total) * 100);
                                            $attentePercent = round(($attente / $total) * 100);
                                        @endphp

                                        <tr>
                                            <td>
                                                <span class="fs-16 text-primary me-2">&#128719;</span> Poster
                                            </td>
                                            <td>
                                                <span class="d-flex align-items-center">
                                                    <span class="me-3">{{ $posterPercent }}%</span>
                                                    <span class="progress w-100 ht-5">
                                                        <span class="progress-bar bg-primary" style="width: {{ $posterPercent }}%"></span>
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <span class="fs-16 text-success me-2">&#128716;</span> Occupé
                                            </td>
                                            <td>
                                                <span class="d-flex align-items-center">
                                                    <span class="me-3">{{ $occuperPercent }}%</span>
                                                    <span class="progress w-100 ht-5">
                                                        <span class="progress-bar bg-success" style="width: {{ $occuperPercent }}%"></span>
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <span class="fs-16 text-warning me-2">&#8987;</span> En attente
                                            </td>
                                            <td>
                                                <span class="d-flex align-items-center">
                                                    <span class="me-3">{{ $attentePercent }}%</span>
                                                    <span class="progress w-100 ht-5">
                                                        <span class="progress-bar bg-warning" style="width: {{ $attentePercent }}%"></span>
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <a href="javascript:void(0);" class="card-footer fs-11 fw-bold text-uppercase text-center">
                            Explore Details
                        </a>
                    </div>
                </div>

            </div>
            <!-- End Main Content -->
<div class="col-xxl-4">
    <div class="card stretch stretch-full">
        <div class="card-header">
            <h5 class="card-title">Likes par Bien</h5>
        </div>
        <div class="card-body custom-card-action">
            <div class="row g-4">
                @foreach($likesParBien as $bien)
                    <div class="col-sm-6">
                        <div class="px-4 py-3 text-center border border-dashed rounded-3">
                            <div class="mx-auto mb-4">
                                <!-- div pour le cercle, avec likes et total -->
                                <div class="goal-progress" data-likes="{{ $bien->likes }}" data-total="{{ $totalLikes }}"></div>
                            </div>
                            <h2 class="fs-13 tx-spacing-1">{{ $bien->type_bien }}</h2>
                            <div class="fs-11 text-muted text-truncate-1-line">
                                {{ $bien->likes }}/{{ $totalLikes }} Likes
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/progressbar.js"></script>

<script>

    document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.goal-progress').forEach(function(el) {
        const likes = parseInt(el.dataset.likes);
        const total = parseInt(el.dataset.total);
        const percent = total > 0 ? likes / total : 0;

        // Crée un cercle de progression
        const circle = new ProgressBar.Circle(el, {
            strokeWidth: 6,
            color: '#007bff',       // couleur du cercle rempli
            trailColor: '#eee',     // couleur du fond
            trailWidth: 1,
            text: {
                value: `${likes}`,   // affiche le nombre de likes au centre
                style: {
                    color: '#000',
                    fontSize: '16px',
                    fontWeight: 'bold'
                }
            },
            svgStyle: { width: '80px', height: '80px' },
        });

        circle.animate(percent); // anime de 0 à percent
    });
});


</script>
                




            
        </div>

        <!-- Footer -->
        <footer class="footer">
            <p class="fs-11 text-muted fw-medium text-uppercase mb-0 copyright">
                Copyright © <script>document.write(new Date().getFullYear());</script>
            </p>
        </footer>

    </main>

    <!-- Styles -->
    <style>
        .chart-container {
            width: 220px;
            height: 220px;
            margin: auto;
        }

        .chart-container canvas {
            width: 100% !important;
            height: 100% !important;
        }
    </style>

    <!-- Script Diagramme Circulaire -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const biensLabels = @json($biensGroupes->pluck('type_bien')->toArray());
            const biensData = @json($biensGroupes->pluck('total')->toArray());

            const ctx = document.getElementById('biensPieChart').getContext('2d');

            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: biensLabels,
                    datasets: [{
                        data: biensData,
                        backgroundColor: ['#0d6efd', '#20c997', '#ffc107', '#dc3545', '#6610f2', '#fd7e14'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return context.label + ': ' + context.parsed + ' biens';
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>




</body>

</html>