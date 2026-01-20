@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

<!-- Card Total responden -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white h-56 p-6 rounded-md shadow-sm flex flex-col justify-between border border-gray-200">
        <div>
            <p class="text-xl lg:text-2xl font-bold p-2 uppercase tracking-wider">Total Responden</p>
        </div>
        <div class="text-right">
            <div class="flex items-baseline justify-end">
                <p class="text-3xl font-bold text-gray-800">{{ $totalResponden }}</p>
            </div>
            <div class="mt-4 text-sm text-gray-400 flex justify-end ">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4 mr-1">
                    <path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z" clip-rule="evenodd" />
                </svg>
                <span>
                    Bulan Ini
                </span>
            </div>
        </div>
    </div>

    <!-- Card Indeks Kepuasan -->
    <div class="bg-white h-56 p-6 rounded-md shadow-sm flex flex-col justify-between border border-gray-200">
        <p class="text-xl lg:text-2xl font-bold p-2 uppercase tracking-wider">Indeks Kepuasan</p>
        <div class="text-right">
            <div>
                <p class="text-3xl font-bold text-gray-900">
                    {{ number_format($indeksKepuasan, 1) }}
                    <span class=" text-xl text-gray-400 font-medium">/ 4.0</span>
                </p>
            </div>
            <div class="mt-4 text-sm text-gray-400">
                Rata-rata bulan ini
            </div>
        </div>
    </div>

    <!-- Card Peringkat Tertinggi -->
    <div class="bg-white h-56 p-6 rounded-md shadow-sm flex flex-col justify-between border border-gray-200">
        <p class="text-xl lg:text-2xl font-bold p-2 uppercase tracking-wider">Kategori Terbaik</p>

        <div class="text-right">
            <div>

                @if($peringkatTertinggi)
                <p class="text-3xl font-bold text-gray-900">
                    {{ number_format($peringkatTertinggi['skor'], 2) }}
                    <span class="text-xl text-gray-400 font-medium">/ 4.0</span>
                </p>
                @else
                <p class="text-xl font-bold text-gray-400">-</p>
                @endif
            </div>

            <div class="mt-4 text-sm text-gray-400">
                @if($peringkatTertinggi)
                {{ $peringkatTertinggi['nama'] }}
                @else
                Belum ada data bulan ini
                @endif
            </div>
        </div>
    </div>

    <!-- Card Peringkat Terendah -->
    <div class="bg-white h-56 p-6 rounded-md shadow-sm flex flex-col justify-between border border-gray-200">
        <p class="text-xl lg:text-2xl font-bold p-2 uppercase tracking-wider">Kategori terendah</p>
        
        <div class="text-right">
            @if($peringkatTerendah)
            <h3 class="text-3xl font-bold text-gray-800">
                {{ number_format($peringkatTerendah['skor'], 2) }}
                <span class="text-xl font-normal text-gray-400">/ 4.0</span>
            </h3>
            @else
            <h3 class="text-xl font-bold text-gray-400">-</h3>
            @endif
            
            <div class="mt-4 text-sm text-gray-400">
                @if($peringkatTerendah)
                {{ $peringkatTerendah['nama'] }}
                @else
                Belum ada data bulan ini
                @endif
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 overflow-hidden flex items-center justify-center">

        <div id="chart" class="w-full flex justify-center"
            data-series='@json($pieSeries)'
            data-labels='@json($pieLabels)'>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 overflow-hidden">

        <div class="w-full">

            <div id="chartbart" class="w-full"
                data-series='@json($barSeries)'
                data-labels='@json($barLabels)'>
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    const pieChartEl = document.querySelector("#chart");
    const pieSeriesData = JSON.parse(pieChartEl.dataset.series);
    const pieLabelsData = JSON.parse(pieChartEl.dataset.labels);

    var optionsPie = {
        series: JSON.parse(pieChartEl.dataset.series),
        chart: {
            width: '90%',
            height: 350,
            type: 'pie',
            events: {
                mounted: (chart) => {
                    window.myPieChart = chart;
                }
            }
        },
        labels: JSON.parse(pieChartEl.dataset.labels),
        legend: {
            position: 'right',
            offsetY: 50,
            itemMargin: {
                horizontal: 10,
                vertical: 5
            }
        },
        colors: ['#10B981', '#3B82F6', '#F59E0B', '#EF4444'],
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: '100%'
                },
                legend: {
                    position: 'bottom'
                }
            },
        }]
    };

    var chartPie = new ApexCharts(pieChartEl, optionsPie);
    chartPie.render();
</script>
<script>
    const barChartEl = document.querySelector("#chartbart");
    const barSeriesData = JSON.parse(barChartEl.dataset.series);
    const barLabelsData = JSON.parse(barChartEl.dataset.labels);

    var optionsBar = {
        series: [{
            name: 'Rata-rata',
            data: JSON.parse(barChartEl.dataset.series) // Langsung di sini
        }],

        chart: {
            height: 350,
            width: '100%',
            type: 'bar',
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            },
            events: {
                mounted: (chart) => {
                    window.myBarChart = chart;
                }
            },
            toolbar: {
                show: false
            }
            // console.log(chart, w, e)
        },
        plotOptions: {
            bar: {
                columnWidth: '50%',
                borderRadius: 4,
                distributed: true,
            }
        },
        colors: ['#3B82F6', '#8B5CF6', '#EC4899', '#F59E0B', '#10B981'],
        dataLabels: {
            enabled: false
        },
        legend: {
            show: false
        },
        yaxis: {
            max: 4,
            title: {
                text: 'Skor (1-4)'
            }
        },
        xaxis: {
            categories: JSON.parse(barChartEl.dataset.labels),
            labels: {
                style: {
                    fontSize: '12px',
                    fontFamily: 'Inter, sans-serif'
                }
            }
        },
        grid: {
            borderColor: '#f1f1f1'
        }
    };

    var chartBar = new ApexCharts(barChartEl, optionsBar);
    chartBar.render();

    const resizeObserver = new ResizeObserver(() => {
        window.requestAnimationFrame(() => {
            if (window.myPieChart) window.myPieChart.resize();
            if (window.myBarChart) window.myBarChart.resize();
        });
    });

    if (pieChartEl && pieChartEl.parentElement) {
        resizeObserver.observe(pieChartEl.parentElement);
    }
    if (barChartEl && barChartEl.parentElement) {
        resizeObserver.observe(barChartEl.parentElement);
    }
</script>
@endpush