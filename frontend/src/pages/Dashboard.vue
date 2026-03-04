<template>
  <div class="q-pa-md" v-if="typeUser=='Program Manager' || typeUser=='Project Manager' || typeUser=='Country Director'">
    <q-layout view="hHh Lpr lff" container style="height: 800px" class="shadow-2 rounded-borders">
      <q-header elevated class="bg-grey-3">
        <q-toolbar>
          <q-btn flat @click="drawer = !drawer" round dense icon="dashboard" color="primary" />
          <q-toolbar-title class="text-cyan-10" style="font-family: Gill Sans MT">Performance visualisation</q-toolbar-title>
          <q-space />
          <q-tabs v-model="tab" shrink inline-label>
            <q-tab name="summary" label="Summary" icon="widgets" class="text-teal"/>
            <q-tab name="activities" label="Activities & Budget" icon="share" class="text-negative"/>
            <q-tab name="indicators" label="Indicators" icon="flag" class="text-accent" />
          </q-tabs>
        </q-toolbar>
      </q-header>

      <q-footer elevated class="bg-grey-3">
        <q-toolbar>
          <q-toolbar-title header class="text-h6 text-center text-cyan-10" style="font-family: Gill Sans MT">Powered by IES & DML</q-toolbar-title>
        </q-toolbar>
      </q-footer>

      <q-drawer
        v-model="drawer"
        :width="250"
        :breakpoint="500"
        show-if-above
        bordered
        content-class="bg-grey-3"
        style="font-size: 14px;"
      >
        <q-scroll-area class="fit">
          <q-list separator>
            <q-item-label header class="text-subtitle2">Select Program & Project</q-item-label>
            <q-expansion-item v-if="typeUser=='Program Manager' || typeUser=='Country Director'" v-for="pg in programs" :key="pg.value"
              :label="pg.label" class="q-px-sm" @click="listprojects(pg.value)"
            >
              <q-item exact clickable>
                <q-item-section>
                  <q-option-group
                    :options="projects"
                    type="radio"
                    name="group"
                    ref="group"
                    color="red"
                    v-model="group"
                    @mousemove="showDashboard"
                    value=""
                    />
                </q-item-section>
              </q-item>
            </q-expansion-item>

            <q-expansion-item v-if="typeUser=='Project Manager'" v-for="pg in programs" :key="pg.value"
              :label="pg.label" class="q-px-sm" @click="listprojectsByManager(pg.value, userId)"
            >
              <q-item exact clickable>
                <q-item-section>
                  <q-option-group
                    :options="projectsByManagers"
                    type="radio"
                    name="group"
                    ref="group"
                    color="red"
                    v-model="group"
                    @mousemove="showDashboard"
                    value=""
                    />
                </q-item-section>
              </q-item>
            </q-expansion-item>
            <q-separator />

          </q-list>
        </q-scroll-area>
      </q-drawer>

      <q-page-container>
        <q-page padding>
          <q-tab-panels v-model="tab" animated>

            <q-tab-panel name="summary">

              <q-card class="my-card" flat bordered>
                <q-item>
                  <q-item-section>
                    <q-item-label class="text-bold" style="font-size: x-large; font-family: Gill Sans MT;" header>
                      SUMMARY OF PROJECT PERFORMANCE
                    </q-item-label>
                  </q-item-section>
                  <q-item-section side>
                    <div class="col-auto">
                      <q-btn color="grey-7" round flat icon="more_vert">
                        <q-menu cover auto-close>
                          <q-list>
                              <q-item clickable v-ripple>
                                  <q-item-section>Show testimonials reports</q-item-section>
                              </q-item>
                              <q-item clickable v-ripple>
                                  <q-item-section>Show implementation reports</q-item-section>
                              </q-item>
                          </q-list>
                        </q-menu>
                      </q-btn>
                    </div>
                  </q-item-section>

                </q-item>

                <q-separator />

                <q-card-section horizontal>
                    <q-card-section class="col-7">
                      <q-list class="full-width" bordered separator>
                        <q-item clickable v-ripple>
                          <q-item-label class="text-h6">Project Achievement Summary</q-item-label>
                        </q-item>

                        <q-item clickable v-ripple>
                          <apexchart type="bar" height="350" width="600" :options="chartOptions2" :series="series2"></apexchart>
                          
                        </q-item>
                      </q-list>
                    </q-card-section>

                    <q-separator vertical />

                    <q-card-section class="col-5">
                      <q-list class="full-width" bordered separator>
                        <q-item clickable v-ripple>
                          <q-item-label class="text-h6">Project Testimonials Summary</q-item-label>
                        </q-item>

                        <q-item clickable v-ripple>

                          <apexchart width="100%" height="350" type="bar" :options="optionsTestimony" :series="seriesTestimony"></apexchart>
                  
                        </q-item>
                      </q-list>  
                    </q-card-section>
                </q-card-section>

                <q-separator />

                <q-card-actions>
                    <q-btn flat dense icon="event" :label="new Date().toLocaleDateString()" />
                    <q-space />
                    <q-btn flat dense color="primary" class="text-overline">
                      © IES SIGMA System
                    </q-btn>
                </q-card-actions>
              </q-card>

            </q-tab-panel>

            <q-tab-panel name="activities">

              <q-card class="my-card" flat bordered>
                <q-item>
                  <q-item-section>
                    <q-item-label class="text-bold" style="font-size: x-large; font-family: Gill Sans MT;" header>
                      ACTIVITIES & BUDGET PERFORMANCE
                    </q-item-label>
                  </q-item-section>
                  <q-item-section side>
                    <div class="col-auto">
                      <q-btn v-if="group!=null" color="primary" @click="exportActivity(group)" dense icon="download" label="Download table of activities">
                      </q-btn>
                    </div>
                  </q-item-section>

                </q-item>
                <q-separator />

                <q-card-section>
                  <div v-for="a in activities" :key="a.value">
                  <div class="flex flex-center items-start q-gutter-md">

                    
                    <q-responsive :ratio="10/3" class="col"> 
                      <q-card class="rounded-borders bg-green-10 text-white q-pa-sm flex">
                        <div class="text-subtitle2">
                          {{a.Activityclosed}}
                        </div>
                        <q-space></q-space>
                        <div>
                          <q-icon name="done" color="white" size="20px"></q-icon>
                        </div>
                        <q-linear-progress size="5px" :value="a.Pourcentageclosed/100" color="grey-5">
                      </q-linear-progress>
                        <div>
                          Activities achieved
                        </div>
                        <q-space></q-space>
                        <div>
                          {{a.Pourcentageclosed}}%
                        </div>
                      </q-card>
                    </q-responsive>

                    <q-responsive :ratio="10/3" class="col">
                      <div class="rounded-borders text-white q-pa-sm flex" style="background: radial-gradient(circle, #35a2ff 0%, #014a88 100%)">
                        <div class="text-subtitle2">
                          {{a.Activityinprogress}}
                        </div>
                        <q-space></q-space>
                        <div>
                          <q-spinner-dots size="20px" color="white" />
                        </div>
                        <q-linear-progress size="5px" :value="a.Pourcentageinprogress/100" color="grey-5">
                      </q-linear-progress>
                        <div>
                          Activities in Progress
                        </div>
                        <q-space></q-space>
                        <div>
                          {{a.Pourcentageinprogress}}%
                        </div>
                      </div>
                    </q-responsive>
                    <q-responsive :ratio="10/3" class="col">
                      <div class="rounded-borders text-white q-pa-sm flex" style="background: radial-gradient(circle, #c5d8e8 0%, #6b2323 100%)">
                        <div class="text-subtitle2">
                          {{a.Activitylate}}
                        </div>
                        <q-space></q-space>
                        <div>
                          <q-spinner-rings color="grey-3" size="20px" />
                        </div>
                        <q-linear-progress size="5px" :value="a.Pourcentagelate/100" color="grey-5">
                      </q-linear-progress>
                        <div>
                          Late activities
                        </div>
                        <q-space></q-space>
                        <div>
                          {{a.Pourcentagelate}}%
                        </div>
                      </div>
                    </q-responsive>
                    <q-responsive :ratio="10/3" class="col">
                      <div class="rounded-borders bg-accent text-white q-pa-sm flex">
                        <div class="text-subtitle2">
                          {{a.Totalactivity}}
                        </div>
                        <q-space></q-space>
                        <div>
                          <q-icon color="grey-3" size="20px" name="add" />
                        </div>
                        <q-linear-progress size="5px" :value="a.Pourcentagetotal/100" color="grey-5">
                      </q-linear-progress>
                        <div>
                          Total of activities
                        </div>
                        <q-space></q-space>
                        <div>
                          {{a.Pourcentagetotal}}%
                        </div>
                      </div>
                    </q-responsive>
                  </div>
                  </div>

                </q-card-section>

                <q-separator />

                <q-card-section horizontal>
                    <q-card-section class="col-7">
                      <q-list class="full-width" bordered separator>
                        <q-item clickable v-ripple>
                          <q-item-label class="text-h6">Budget consumption per phase</q-item-label>
                        </q-item>

                        <q-item clickable v-ripple>

                          <apexchart width="600" height="350" type="bar" :options="options1" :series="seriesmulti"></apexchart>
                  
                        </q-item>
                      </q-list> 
                    </q-card-section>

                    <q-separator vertical />

                    <q-card-section class="col-5">
                      <q-list class="full-width" bordered separator>
                        <q-item clickable v-ripple>
                          <q-item-label class="text-h6">Activities implementation per phase</q-item-label>
                        </q-item>

                        <q-item clickable v-ripple>
                          <apexchart width="400" height="350" type="bar" :options="optionsAssignment" :series="seriesAssignment"></apexchart>
                          
                        </q-item>
                      </q-list>

                       
                    </q-card-section>
                </q-card-section>

                <q-separator />

                <q-card-actions>
                    <q-btn flat dense icon="event" :label="new Date().toLocaleDateString()" />
                    <q-space />
                    <q-btn flat dense color="primary"  class="text-overline">
                      © IES SIGMA System
                    </q-btn>
                </q-card-actions>
              </q-card>
            </q-tab-panel>

            <q-tab-panel name="indicators">
              <q-table bordered grid-header separator="cell" title="Performance of Indicators" color="primary"
                      :grid="$q.screen.xs" :data="data"
                      :columns="columns" row-key="name"
                      binary-state-sort
                      :filter="filter" selection="single"
                      :selected.sync="selected"
                    >
                    <template v-slot:top-right class="row items-start q-gutter-md">
                        <q-input filled dense debounce="500" v-model="filter" placeholder="Search" class="col">
                        <template v-slot:append>
                            <q-icon name="search" />
                        </template>
                        </q-input>
                        <q-btn
                        color="primary"
                        icon-right="archive"
                        label="Export to csv"
                        no-caps
                        @click="exportTable"
                      />
                    </template>

                </q-table>
            </q-tab-panel>
          </q-tab-panels>
          <q-dialog v-model="showExport" persistent>
              <export-csv :projectId="projectId"></export-csv>
          </q-dialog>
        </q-page>
      </q-page-container>
    </q-layout>
  </div>
</template>

<script>
import axios from 'axios'
import { exportFile } from 'quasar'
import Vue from 'vue'
import VueApexCharts from 'vue-apexcharts'
import mysession from 'vue-session'
Vue.use(mysession)

Vue.component('apexchart', VueApexCharts)

function wrapCsvValue (val, formatFn) {
  let formatted = formatFn !== void 0
    ? formatFn(val)
    : val

  formatted = formatted === void 0 || formatted === null
    ? ''
    : String(formatted)

  formatted = formatted.split('"').join('""')
  /**
   * Excel accepts \n and \r in strings, but some other CSV parsers do not
   * Uncomment the next two lines to escape new lines
   */
  // .split('\n').join('\\n')
  // .split('\r').join('\\r')

  return `"${formatted}"`
}

export default {
  data () {
    return {
      drawer: true,
      userId: this.$session.get(1),
      username: this.$session.get(2),
      typeUser: this.$session.get(3),
      tab: 'summary',
      group: null,
      projectId: null,
      selected: [],
      filter: '',
      programs: [],
      projects: [],
      projectsByManagers: [],
      activities: [],
      seriesTestimony: [],
      optionsTestimony: [],
      showExport: false,

      series2: [],
      chartOptions2: {
        chart: {
          type: 'bar',
          height: 380
        },
        plotOptions: {
          bar: {
            barHeight: '100%',
            distributed: true,
            horizontal: true,
            dataLabels: {
              position: 'bottom'
            },
          }
        },
        colors: ['#2d4d1f', '#752975cc', '#ba1616', '#1091b5'
        ],
        dataLabels: {
          enabled: true,
          textAnchor: 'start',
          style: {
            colors: ['#fff']
          },
          // formatter: function (val, opt) {
          //   return opt.w.globals.labels[opt.dataPointIndex] + ":  " + val
          // },
          offsetX: 0,
          dropShadow: {
            enabled: true
          }
        },
        stroke: {
          width: 1,
          colors: ['#fff']
        },
        xaxis: {
          categories: ['Activities achieved (%)', 'Indicators achieved (%)', 'Budget consumed (%)', 'Time consumed (%)'
          ],
        },
        yaxis: {
          labels: {
            show: true
          }
        },
        tooltip: {
          theme: 'dark',
          x: {
            show: false
          },
          y: {
            title: {
              formatter: function () {
                return ''
              }
            }
          }
        }
      },

      seriesmulti: [],
      options1: {},

      seriesAssignment: [],
      optionsAssignment: {},

      columns: [
        {
          name: 'Indicator',
          required: true,
          label: 'Indicator',
          align: 'left',
          field: row => row.name,
          sortable: true
        },
        { name: 'Purpose', align: 'left', label: 'Purpose', field: 'Purpose', sortable: true },
        { name: 'Target', label: 'Target (LOP)', field: 'Target', sortable: true },
        { name: 'Achieved', label: 'Achieved (#)', field: 'Achieved', sortable: true },
        { name: 'Performance', label: 'Performance rate (%)', field: 'Performance', sortable: true },
        { name: 'Ecart', label: 'Ecart', field: 'Ecart', sortable: true },
        { name: 'Comment', label: 'Comment', field: 'Comment', sortable: true }
      ],

      data: []
    }
  },
  created () {
    this.listPrograms()
    this.$q.loading.show({
      backgroundColor: 'purple-1',
      delay: 0
    })
    setTimeout(() => {
      this.$q.loading.hide()
    }, 1300)
  },
  methods: {
    listPrograms () {
      axios.get(this.$urlServer + 'programControllers/listProgram.php', {
      }).then((dataFront) => {
        this.programs = dataFront.data
      })
    },
    listprojects (idProgram) {
      axios.get(this.$urlServer + 'projectControllers/listProject.php', {
        params: {
            idProgram: idProgram
        }
      }).then((dataFront) => {
        this.projects = dataFront.data
      })
    },
    listprojectsByManager (idProgram, userId) {
      axios.get(this.$urlServer + 'projectControllers/listProjectForManager.php', {
        params: {
          idProgram: idProgram,
          userId: userId
        }
      }).then((dataFront) => {
        this.projectsByManagers = dataFront.data
      })
    },
    listTestimony () {
      axios.get(this.$urlServer + 'dashboardControllers/testimonyDashboard.php', {
        params: {
          projectId: this.group
        }
      }).then((dataFront) => {
        this.seriesTestimony = dataFront.data[0].series
        this.optionsTestimony = dataFront.data[0].chartOptions
      })
    },
    summarizeProject () {
      axios.get(this.$urlServer + 'dashboardControllers/summaryDashboard.php', {
        params: {
          projectId: this.group
        }
      }).then((dataFront) => {
        this.series2 = dataFront.data[0].series
      })
    },
    dashActivity () {
      axios.get(this.$urlServer + 'dashboardControllers/activityDashboard.php', {
        params: {
          projectId: this.group
        }
      }).then((dataFront) => {
        this.seriesmulti = dataFront.data[0].series
        this.options1 = dataFront.data[0].chartOptions
      })
    },
    sumarizeActivity () {
      axios.get(this.$urlServer + 'dashboardControllers/numberActivityDashboard.php', {
        params: {
          projectId: this.group
        }
      }).then((dataFront) => {
        this.activities = dataFront.data
      })
    },
    dashAssignment () {
      axios.get(this.$urlServer + 'dashboardControllers/assignedActivityDashboard.php', {
        params: {
          projectId: this.group
        }
      }).then((dataFront) => {
        this.seriesAssignment = dataFront.data[0].series
        this.optionsAssignment = dataFront.data[0].chartOptions
      })
    },
    dashIndicator () {
      axios.get(this.$urlServer + 'dashboardControllers/indicatorDashboard.php', {
        params: {
          projectId: this.group
        }
      }).then((dataFront) => {
        this.data = dataFront.data
      })
    },
    showDashboard () {
      this.listTestimony()
      this.summarizeProject()
      this.dashActivity()
      this.dashAssignment()
      this.sumarizeActivity()
      this.dashIndicator()
      this.projectId = this.group
    },

    exportActivity (id) {
      this.projectId = id
      this.showExport = true
    },

    exportTable () {
      // naive encoding to csv format
      const content = [ this.columns.map(col => wrapCsvValue(col.label)) ].concat(
        this.data.map(row => this.columns.map(col => wrapCsvValue(
          typeof col.field === 'function'
            ? col.field(row)
            : row[col.field === void 0 ? col.name : col.field],
          col.format
        )).join(','))
      ).join('\r\n')

      const status = exportFile(
        'table-export.csv',
        content,
        'text/csv'
      )

      if (status !== true) {
        this.$q.notify({
          message: 'Browser denied file download...',
          color: 'negative',
          icon: 'warning'
        })
      }
    }
  },

  components: {
    'export-csv': require('components/activity/ExportCsv.vue').default
  }
}
</script>
