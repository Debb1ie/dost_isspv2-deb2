<template>
  <div>
    <div class="chart-container">
      <div class="chart-overlay" ref="highchartsRef"></div>
      <slot></slot>
        <p class="totalVal" :class="{ lowered : isClicked }" :style="{ color: this.chartData.numColor }">{{ this.chartData.prefix + totalDisplay }}</p>
    </div>
  </div>
</template>
<style lang="css" scoped>
.chart-container {
  position: relative;
  width: 100%;
  height: 250px;
}

.chart-overlay {
  position: absolute;
  top: 95%;
  left: 50%;
  transform: translate(-50%, -90%);
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
  min-width: 100%;
  max-width: 140px;
  height: 290px;
  pointer-events: auto;
}

.totalVal {
  position: absolute;
  top: 40%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-size: large;
  color: white;
  z-index: 10;
  align-items: baseline;
  transition: transform 0.3s ease;
}

.totalVal.lowered {
  transform: translate(-50%, 3%);
}
</style>
<script>
import Highcharts, { color } from 'highcharts';
import drilldown from 'highcharts/modules/drilldown';

drilldown(Highcharts);

export default {
  props: {
    chartData: {
      type: Object,
      required: true
    },
    disableDrilldownBreadcrumb: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      drilldownPoint: null,
      isClicked: false,
      totalDisplay: this.chartData.total,
      subtotal: 0,
      name: '',
      prevData: null
    };
  },
  mounted() {
    this.renderChart();
  },
  watch: {
    chartData: {
      handler() {
        this.updateChartData();
        if (this.drilldownPoint) {
          this.chart.series[0].chart.options.drilldown.series = this.chartData.drilldownData;
          this.chart.addSeriesAsDrilldown(this.drilldownPoint, this.chartData.drilldownData.find(series => series.id === this.drilldownPoint.drilldown));

          this.drilldownPoint = null;
        }
      },
      deep: true
    }
  },
  methods: {
    renderChart() {
      this.chart = Highcharts.chart(this.$refs.highchartsRef, {
        chart: {
          type: 'pie',
          backgroundColor: null,
          events: {
            drillup: this.resetPosition
          }
        },
        legend: {
          enabled: true,
          itemStyle: {
              color: this.chartData.legendColor
          },
          // layout: 'vertical',
          // align: 'right',
          // verticalAlign: 'bottom middle',
          // floating: true,
          // maxHeight: 200, // Set a maximum height for the legend
          scrollable: true, // Enable scrolling
          useHTML: true
        },
        colors: this.chartData.backgroundColor,
        credits: {
          enabled: false
        },
        title: 'none',
        plotOptions: {
          pie: {
            innerSize: '60%',
            showInLegend: true,
          },
          series: {
            borderRadius: 1,
            borderColor: 'none',
            shadow: 100,
            dataLabels: [{
              enabled: true,
              distance: 'none',
              format: '',
            }, {
              enabled: true,
              distance: '-5%',
              softConnector: true,
              borderRadius: 15,
              backgroundColor: 'auto',
              color: this.chartData.numColor,
              shadow: '0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1)',
              filter: {
                property: 'percentage',
                operator: '>',
                value: 1
              },
              format: '{point.y}%',
              style: {
                fontSize: '0.9em',
                textOutline: 'none',
                color: 'black',
              }
            }],
            cursor: 'pointer',
            point: {
              events: {
                click: this.handlePointClick,
                legendItemClick: function(e){
                    e.preventDefault();
                }
              }
            }
          },
        },
        accessibility: {
          enabled: false
        },
        series: [{
          name: this.chartData.title,
          colorByPoint: true,
          data: this.chartData.mainData,
        }],
        tooltip: {
          headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
          pointFormat: '<span style="color:{point.color}">{point.name}</span>: ' + '<b>{point.value}</b> of total<br/>'
        },
        drilldown: {
          series: this.chartData.drilldownData,
          breadcrumbs: {
            position: {
              align: 'center',
              verticalAlign: 'top',
              y: -40
            },
            buttonTheme: {
              fill: '#f7f7f7',
              padding: 8
            },
            showFullPath: true
          },
        }
      });
    },
    updateChartData() {
      const mainSeries = this.chart.series[0];

      const isNewData = JSON.stringify(this.chartData.mainData) !== JSON.stringify(this.prevData);

      if (isNewData) {
        this.totalDisplay = this.chartData.total.toLocaleString();
        this.prevData = this.chartData.mainData;
      }

      mainSeries.setData(this.chartData.mainData, false);
      this.chart.options.drilldown.series = this.chartData.drilldownData;
      this.chart.redraw();
      if(this.subtotal == 0) {
        this.totalDisplay = this.chartData.total.toLocaleString();
      }
    },
    handlePointClick(event) {
      console.log('clicked');
      if(this.chartData.isDrilldown == 0) {
        this.isClicked = true;
        this.totalValue(event.point);
      }
      if (event.point.drilldown) {
        this.isClicked = true;
        this.drilldownPoint = event.point;
        this.$emit('point-click', event.point.drilldown);
      }
    },
    resetPosition() {
      this.isClicked = false;
      this.totalDisplay = this.chartData.total.toLocaleString();
    },
    totalValue(value) {
      if(value.subtotal != undefined) {
        this.subtotal = value.subtotal;
        this.totalDisplay = this.subtotal.toLocaleString();
        this.name = value.name;
      }
      else if (value.subotal != undefined && value.name != this.name) {
        this.subtotal = 0;
      }
      else {
        this.totalDisplay = this.subtotal.toLocaleString();
      }
    },
  }
};
</script>
