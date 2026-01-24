import { initApexcharts } from '../components/apexcharts.js';

const $daftplugAdmin = document.getElementById('daftplugAdmin');
const jsVars = window[`progressify_admin_js_vars`] || {};

class PwaUsersDataManager {
  constructor() {
    this.usersData = null;
    this.currentPeriod = 'last-7-days';
    this.chart = null;

    // UI elements
    this.activeUsersElement = $daftplugAdmin.querySelector('#activePwaUsers');
    this.chartContainer = $daftplugAdmin.querySelector('#pwaInstallsChart');
    
  }

  init() {
    initApexcharts();
    this.loadData();

    
  }

  

  async loadData() {
    try {
      const response = await fetch(`${wpApiSettings.root}progressify/v1/pwa-users/fetch`, {
        credentials: 'same-origin',
        headers: {
          'X-WP-Nonce': wpApiSettings.nonce,
        },
      });

      if (!response.ok) throw new Error('Network response was not ok');

      const result = await response.json();
      if (result.status === 'success') {
        this.usersData = result.data;
        this.updateUI();
      }
    } catch (error) {
      console.error('Error loading PWA users data:', error);
    }
  }

  filterInstallationsByPeriod() {
    // If no installations at all, fallback to generateEmptyDates
    if (!this.usersData?.installations.length) {
      return this.generateEmptyDates();
    }

    const today = new Date();
    today.setHours(23, 59, 59, 999);
    let startDate;

    switch (this.currentPeriod) {
      case 'last-7-days':
        startDate = new Date(today);
        startDate.setDate(startDate.getDate() - 6);
        break;
      
      default:
        // fallback = last 7 days
        startDate = new Date(today);
        startDate.setDate(startDate.getDate() - 6);
    }
    startDate.setHours(0, 0, 0, 0);

    

    // ------------------------------------
    // 2) Daily grouping (7 or 28 days)
    // ------------------------------------
    const dateArray = [];
    const currentDate = new Date(startDate);

    while (currentDate <= today) {
      // shortDate => "Jan 14"
      const shortLabel = currentDate.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
      });
      // date => "January 14, 2025"
      const longLabel = currentDate.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      });

      dateArray.push({
        date: longLabel,
        shortDate: shortLabel,
        count: 0,
      });
      currentDate.setDate(currentDate.getDate() + 1);
    }

    // Fill in actual data from DB, grouped by that same "shortLabel"
    const installationsMap = new Map(
      this.usersData.installations
        .filter((item) => {
          const d = new Date(item.date);
          return d >= startDate && d <= today;
        })
        .map((item) => {
          const shortKey = new Date(item.date).toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
          });
          return [shortKey, parseInt(item.count)];
        })
    );

    // Merge counts into dateArray
    const results = dateArray.map((obj) => ({
      date: obj.date,
      shortDate: obj.shortDate,
      count: installationsMap.get(obj.shortDate) || 0,
    }));
    return results;
  }

  generateEmptyDates() {
    // If we truly have no data, just produce
    // daily placeholders for the last 7 days by default
    const dates = [];
    const today = new Date();
    today.setHours(23, 59, 59, 999);

    let days = 7; // default

    switch (this.currentPeriod) {
      case 'last-7-days':
        days = 7;
        break;
      
      default:
        days = 7;
        break;
    }

    for (let i = days; i >= 0; i--) {
      const d = new Date(today);
      d.setDate(d.getDate() - i);

      const shortLabel = d.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
      });
      const longLabel = d.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      });

      dates.push({
        date: longLabel,
        shortDate: shortLabel,
        count: 0,
      });
    }
    return dates;
  }

  

  updateUI() {
    this.updateActiveUsersCount(this.usersData.activeUsers);
    this.updateChart(this.filterInstallationsByPeriod());
    
  }

  updateActiveUsersCount(active) {
    if (this.activeUsersElement) {
      this.activeUsersElement.textContent = active.toLocaleString();
    }
  }

  

  updateChart(installations) {
    const axisLabels = installations.map((item) => item.shortDate);
    const counts = installations.map((item) => item.count);
    const emptyData = counts.every((c) => c === 0);

    if (!this.chart) {
      this.chart = this.createChart(axisLabels, counts, installations);
      return;
    }

    this.chart.updateOptions(
      {
        series: [
          {
            name: wp.i18n.__('PWA Installs', 'progressify'),
            data: counts,
          },
        ],
        xaxis: {
          categories: axisLabels, // short label
        },
        yaxis: {
          min: emptyData ? 0 : undefined,
          max: emptyData ? 10 : undefined,
          labels: {
            align: 'left',
            style: {
              colors: '#9ca3af',
              fontSize: '12px',
              fontFamily: 'Inter, ui-sans-serif',
              fontWeight: 400,
            },
            formatter: (val) => (val >= 1000 ? `${val / 1000}k` : val),
          },
        },
        tooltip: {
          custom: ({ series, seriesIndex, dataPointIndex }) => {
            if (dataPointIndex == null || dataPointIndex < 0 || dataPointIndex >= installations.length) {
              return '';
            }
            // Full label in tooltip
            const dateLabel = installations[dataPointIndex].date;
            const installCount = series[seriesIndex][dataPointIndex] || 0;

            return `
              <div class="ms-0.5 mb-2 bg-white border border-gray-200 text-gray-800 rounded-lg shadow-md min-w-32">
                <div class="apexcharts-tooltip-title font-semibold !text-sm !bg-white !border-gray-200 text-gray-800 rounded-t-lg">
                  ${dateLabel}
                </div>
                <div class="apexcharts-tooltip-series-group !flex !justify-between order-1 text-[12px]">
                  <span class="flex items-center">
                    <span class="apexcharts-tooltip-marker !w-2.5 !h-2.5 !me-1.5 !rounded-sm bg-blue-600"></span>
                    <div class="apexcharts-tooltip-text">
                      <div class="apexcharts-tooltip-y-group !py-0.5">
                        <span class="apexcharts-tooltip-text-y-value !font-medium text-gray-500 !ms-auto">
                          ${wp.i18n.__('PWA Installs', 'progressify')}:
                        </span>
                      </div>
                    </div>
                  </span>
                  <span class="apexcharts-tooltip-text-y-label text-gray-500 ms-2">
                    ${installCount}
                  </span>
                </div>
              </div>
            `;
          },
        },
      },
      true,
      true
    );
  }

  createChart(dates, counts, installations) {
    const emptyData = counts.every((c) => c === 0);

    // Clear the container before creating the chart
    this.chartContainer.innerHTML = '';

    const chartOptions = {
      chart: {
        type: 'area',
        height: 300,
        toolbar: { show: false },
        zoom: { enabled: false },
      },
      series: [
        {
          name: wp.i18n.__('PWA Installs', 'progressify'),
          data: counts,
        },
      ],
      dataLabels: {
        enabled: false,
      },
      colors: ['#2563eb'],
      stroke: {
        curve: 'smooth',
        width: 2,
        colors: ['#2563eb'],
      },
      fill: {
        type: 'gradient',
        gradient: {
          type: 'vertical',
          shadeIntensity: 1,
          gradientToColors: ['#2563eb'],
          opacityFrom: 0.5,
          opacityTo: 0.0,
          stops: [0, 90, 100],
        },
      },
      legend: {
        show: false,
      },
      grid: {
        borderColor: '#e5e7eb',
      },
      xaxis: {
        type: 'category',
        tickPlacement: 'on',
        categories: dates, // short label
        axisBorder: {
          show: false,
        },
        axisTicks: {
          show: false,
        },
        crosshairs: {
          stroke: {
            dashArray: 0,
          },
          dropShadow: {
            show: false,
          },
        },
        tooltip: {
          enabled: false,
        },
        labels: {
          style: {
            colors: '#9ca3af',
            fontSize: '13px',
            fontFamily: 'Inter, ui-sans-serif',
            fontWeight: 400,
          },
        },
      },
      yaxis: {
        min: emptyData ? 0 : undefined,
        max: emptyData ? 10 : undefined,
        labels: {
          align: 'left',
          style: {
            colors: '#9ca3af',
            fontSize: '12px',
            fontFamily: 'Inter, ui-sans-serif',
            fontWeight: 400,
          },
          formatter: (val) => (val >= 1000 ? `${val / 1000}k` : val),
        },
      },
      tooltip: {
        custom: ({ series, seriesIndex, dataPointIndex }) => {
          if (dataPointIndex == null || dataPointIndex < 0 || dataPointIndex >= installations.length) {
            return '';
          }
          const dateLabel = installations[dataPointIndex].date;
          const installCount = series[seriesIndex][dataPointIndex] || 0;

          return `
            <div class="ms-0.5 mb-2 bg-white border border-gray-200 text-gray-800 rounded-lg shadow-md min-w-32">
              <div class="apexcharts-tooltip-title font-semibold !text-sm !bg-white !border-gray-200 text-gray-800 rounded-t-lg">
                ${dateLabel}
              </div>
              <div class="apexcharts-tooltip-series-group !flex !justify-between order-1 text-[12px]">
                <span class="flex items-center">
                  <span class="apexcharts-tooltip-marker !w-2.5 !h-2.5 !me-1.5 !rounded-sm" style="background: #2563eb"></span>
                  <div class="apexcharts-tooltip-text">
                    <div class="apexcharts-tooltip-y-group !py-0.5">
                      <span class="apexcharts-tooltip-text-y-value !font-medium text-gray-500 !ms-auto">
                        ${wp.i18n.__('PWA Installs', 'progressify')}:
                      </span>
                    </div>
                  </div>
                </span>
                <span class="apexcharts-tooltip-text-y-label text-gray-500 ms-2">
                  ${installCount}
                </span>
              </div>
            </div>
          `;
        },
      },
      responsive: [
        {
          breakpoint: 568,
          options: {
            chart: {
              height: 200,
            },
            xaxis: {
              labels: {
                style: {
                  fontSize: '11px',
                },
                offsetX: -2,
              },
            },
            yaxis: {
              labels: {
                style: {
                  fontSize: '11px',
                },
              },
            },
          },
        },
      ],
    };

    const chart = new ApexCharts(this.chartContainer, chartOptions);
    chart.render();
    return chart;
  }
}

export function initPwaUsersData() {
  const pwaUsersDataManager = new PwaUsersDataManager();
  pwaUsersDataManager.init();
}
