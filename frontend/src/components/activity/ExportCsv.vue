<template>
    <q-layout view="hHh Lpr lff" container style="height: 700px; max-width: 1500px; width: 100%;" class="shadow-2 rounded-borders q-pa-sm">
        <q-header elevated class="bg-grey-3">
            <q-toolbar>
                <q-toolbar-title class="text-primary text-h6">Table of activities</q-toolbar-title>
                <q-space />
                <q-btn flat round dense icon="close" color="red" v-close-popup></q-btn>
            </q-toolbar>
        </q-header>
        <q-page-container>
            <q-page>
                <q-table bordered separator="cell" title="Performance of Activities"
                :data="data"
                :columns="columns"
                row-key="name"
                binary-state-sort
                :filter="filter" 
                >
                <template v-slot:body="props">
                      <q-tr :props="props">
                        <td><q-checkbox v-model="right" /></td>
                        
                        <q-td key="name" :props="props">
                          {{ props.row.name }}
                        </q-td>
                        <q-td key="Status" :props="props">
                          {{ props.row.Status }}
                        </q-td>
                        <q-td key="Budget" :props="props">
                          {{ props.row.Budget }}
                        </q-td>
                        <q-td key="Consumed" :props="props">
                          <div class="text-pre-wrap">{{ props.row.Consumed }}</div>
                        </q-td>
                        <q-td key="Rate" :props="props">
                          {{ props.row.Rate }}
                        </q-td>
                        <q-td key="Ecart" :props="props">
                          {{ props.row.Ecart }}
                          
                        </q-td>
                        <q-td key="Duration" :props="props">{{ props.row.Duration }}
                        </q-td>
                        <q-td key="Comment" :props="props">
                          {{ props.row.Comment }}
                          <q-popup-edit v-model="props.row.Comment" title="Add Comment here" icon="comment" buttons v-slot="scope">
                            <q-input v-model="scope.value" dense autofocus />
                          </q-popup-edit>
                        </q-td>
                      </q-tr>
                    </template>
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
                <!-- <div class="q-mt-md">
                  Selected: {{ JSON.stringify(selected) }}
                </div> -->
            </q-page>
        </q-page-container>
    </q-layout>
   
  </template>
  
  <script lang="js">
  import axios from 'axios'
  import { exportFile } from 'quasar'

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
  
    const columns = [
        { name: '', label: '', field: '' },
        {
          name: 'name',
          required: true,
          label: 'Activity',
          align: 'left',
          field: row => row.name,
          format: val => `${val}`,
          sortable: true
        },
        { name: 'Status', align: 'left', label: 'Status', field: 'Status' },
        { name: 'Budget', align: 'right', label: 'Budget ($)', field: 'Budget' },
        { name: 'Consumed', label: 'Consumed ($)', field: 'Consumed' },
        { name: 'Rate', label: 'Consumption rate (%)', field: 'Rate' },
        { name: 'Ecart', label: 'Ecart ($)', field: 'Ecart' },
        { name: 'Duration', label: 'Duration (days)', field: 'Duration' },
        { name: 'Comment', label: 'Comment', field: 'Comment' }
      ]
  export default {
    props: ['projectId'],
    data () {
      return {
        filter: '',
        right: false,
        selected: [],
        columns,
        data: []
        
      }
    },
    created () {
        this.dashActivity()
    },
    methods: {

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
        'table-ctivities.csv',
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
    },

    dashActivity () {
      axios.get(this.$urlServer + 'dashboardControllers/summaryOfActivity.php', {
        params: {
          projectId: this.projectId
        }
      }).then((dataFront) => {
        this.data = dataFront.data
      })
    },
  
    }
  }
  </script>
  
  <style lang="sass" scoped>
  </style>
  