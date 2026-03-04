<template>
    <q-page class="q-pa-sm">
        <q-layout view="hHh Lpr lff" container style="height: 700px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                <q-toolbar-title class="text-dark" v-if="parameter== 'Specific objective'"> {{ this.codeGoal }} : PANEL OF INDICATORS</q-toolbar-title>
                <q-toolbar-title class="text-dark" v-if="parameter== 'Result'">{{ this.codeResult }} : PANEL OF INDICATORS</q-toolbar-title>
                <q-toolbar-title class="text-dark" v-if="parameter== 'Product'"> {{ this.codeProduct }} : PANEL OF INDICATORS</q-toolbar-title>
                <q-space />
                <q-btn side color="accent" icon-right="flag" label="Add Indicator" no-caps @click="showAddIndicator = true" />
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page>

                    <!-- Forme de table -->
                    <q-markup-table flat bordered :grid="$q.screen.xs" separator="cell">
                    <thead class="bg-grey-2">
                      <tr>
                        <th class="text-left">Name of indicator</th>
                        <th class="text-left">Purpose (Objective)</th>
                        <th class="text-left">Type of value</th>
                        <th class="text-right">Target (LOP)</th>
                        <th class="text-left">Data source</th>
                        <th class="text-left">Status</th>
                        <th class="text-center">Actions</th>
                        <th class="text-center">Monitoring</th>
                        <th class="text-center">Edition</th>
                      </tr>
                    </thead>
                      <tbody class="bg-white">
                        <tr v-for="indicator in indicators" :key="indicator.value" :title="indicator.Comment">
                          <td class="text-left">
                            <q-btn-dropdown flat dense no-caps label="Show indicator">
                              <q-list separator bordered>
                                  <q-item clickable v-close-popup>
                                  <q-item-section>
                                      <q-item-label class="q-pa-md">{{ indicator.label }}</q-item-label>
                                  </q-item-section>
                                  </q-item>
                              </q-list>
                            </q-btn-dropdown>
                            
                          </td>
                          <td class="text-left">{{ indicator.Purpose }}</td>
                          <td class="text-left">{{ indicator.Type }}</td>
                          <td class="text-right">{{ indicator.Target }}</td>
                          <td class="text-left">{{ indicator.Datasource }}</td>
                          <td class="text-left">{{ indicator.Status }}</td>

                          <td class="text-center">
                            <q-btn @click="assignIndicator (indicator.value, indicator.label, indicator.Target, indicator.ProjectId)" dense icon="share" label="Share with IP" color="accent" title="Share indicator with implementors"></q-btn>
                          </td>
                          
                          <td class="text-center">
                            <q-btn @click="routeFill(indicator.value, indicator.label, 'Indicator')" flat dense icon="archive" color="negative" no-caps title="Show Implementation reports" label="Show reports"></q-btn>
                          </td>
                          <td class="text-center">
                            <q-btn @click="closeIndicator(indicator.value)" v-if="indicator.Status=='In progress'" flat dense icon="close" color="red" title="Close indicator"></q-btn>
                            <q-btn @click="launchIndicateur(indicator.value)" v-if="indicator.Status!='In progress'" flat dense icon="refresh" color="accent" title="Launch indicator"></q-btn>
                            <q-btn @click="editIndicator(indicator.value, indicator.label, indicator.Target, indicator.Comment)" flat dense icon="edit" color="primary" title="Edit indicator"></q-btn>
                            <q-btn @click="deleteIndicator(indicator.value)" side flat dense icon="delete" color="negative" title="Delete indicator"></q-btn>
                          </td>
                        </tr>
                        
                      </tbody>

                  </q-markup-table>

                    <q-dialog v-model="showAddIndicator" persistent>
                        <add-indicator 
                            :parameter="parameter" :idGoal="idGoal" :codeGoal="codeGoal"
                            :idProduct="idProduct" :codeProduct="codeProduct"
                            :idResult="idResult" :codeResult="codeResult">
                        </add-indicator>
                    </q-dialog>
                    <q-dialog v-model="showEditIndicator" persistent>
                      <edit-indicator :idIndicator="idIndicator" :nameIndicator="nameIndicator" :targetIndicator="target" :commentIndicator="comment"></edit-indicator>
                    </q-dialog>
                    <q-dialog v-model="showAssignIndicator" persistent>
                      <assign-indicator :idIndicator="idIndicator" :nameIndicator="nameIndicator" :target="target" :idProject="idProject"></assign-indicator>
                    </q-dialog>

                </q-page>
            </q-page-container>
        </q-layout>
    </q-page>
</template>

<script>
import vue from 'vue'
import axios from 'axios'
import mysession from 'vue-session'
vue.use(mysession)
export default {
    props: {
      idGoal: null,
      codeGoal: null,
      idResult: null,
      codeResult: null,
      idProduct: null,
      codeProduct: null,
      getIndicator: null,
      parameter: null
    },
  data () {
    return {
        showAddIndicator: false,
        showAssignIndicator: false,
        showEditIndicator: false,
        idIndicator: null,
        nameIndicator: null,
        target: null,
        comment: null,
        idProject: null,
        indicators: []
    }
  },
  created () {
    if (this.parameter == 'Product') {
        this.listIndicatorsProduct()
    }
    else if (this.parameter == 'Result') {
        this.listIndicatorsResult()
    }
    else if (this.parameter == 'Specific objective') {
      this.listIndicatorsGoal()
    }
  },
  methods: {
    listIndicatorsProduct () {
      axios.get(this.$urlServer + 'indicatorControllers/listIndicatorProduct.php', {
        params: {
            productId: this.idProduct
        }
      }).then((dataFront) => {
        this.indicators = dataFront.data
      })
    },
    listIndicatorsResult () {
      axios.get(this.$urlServer + 'indicatorControllers/listIndicatorResult.php', {
        params: {
            resultId: this.idResult
        }
      }).then((dataFront) => {
        this.indicators = dataFront.data
      })
    },
    listIndicatorsGoal () {
      axios.get(this.$urlServer + 'indicatorControllers/listIndicatorSpecificGoal.php', {
        params: {
          goalId: this.idGoal
        }
      }).then((dataFront) => {
        this.indicators = dataFront.data
      })
    },
    routeFill (val, name, parameter) {
        this.getIndicator(val, name, parameter)
        this.$router.push('/monitoring')
    },
    assignIndicator (id, name, target, idProject) {
      this.idIndicator = id
      this.nameIndicator = name
      this.target = target
      this.idProject = idProject
      this.showAssignIndicator = true
    },
    editIndicator (id, name, target, comment) {
      this.idIndicator = id
      this.nameIndicator = name
      this.target = target
      this.comment = comment
      this.showEditIndicator = true
    },
    launchIndicateur (id) {
        this.$q.dialog({
            title: 'Confirm Launching',
            message: 'Do you really want to launch this indicateur and start receiving reports ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'indicatorControllers/changeIndicatorStatus.php', {
                params: {
                  indicatorId: id,
                  status: 'In progress'
                }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Indicator successfully launched !',
                ok: {
                push: true
                },
                persistent: true
            })
            if (this.parameter == 'Product') {
                this.listIndicatorsProduct()
            }
            else if (this.parameter == 'Result') {
                this.listIndicatorsResult()
            }
            else if (this.parameter == 'Specific objective') {
              this.listIndicatorsGoal()
            }
          })
      })
    },
    closeIndicator (id) {
        this.$q.dialog({
            title: 'Confirm Closing',
            message: 'Do you really want to close this Indicator and stop receiving reports ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'indicatorControllers/changeIndicatorStatus.php', {
              params: {
                indicatorId: id,
                status: 'Closed'
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Indicator successfully closed !',
                ok: {
                push: true
                },
                persistent: true
            })
            if (this.parameter == 'Product') {
                this.listIndicatorsProduct()
            }
            else if (this.parameter == 'Result') {
                this.listIndicatorsResult()
            }
            else if (this.parameter == 'Specific objective') {
              this.listIndicatorsGoal()
            }
            })
        })
    },
    deleteIndicator (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this indicator ? \n Not that indicator deletion includes deletion of all reports related',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'indicatorControllers/deleteIndicator.php', {
              params: {
                indicatorId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Indicator successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            if (this.parameter == 'Product') {
                this.listIndicatorsProduct()
            }
            else if (this.parameter == 'Result') {
                this.listIndicatorsResult()
            }
            else if (this.parameter == 'Specific objective') {
              this.listIndicatorsGoal()
            }
            })
        })
    }
  },

  components: {
    'add-indicator': require('components/indicator/AddIndicator.vue').default,
    'edit-indicator': require('components/indicator/EditIndicator.vue').default,
    'assign-indicator': require('components/indicator/AssignIndicator.vue').default
  }
}
</script>
