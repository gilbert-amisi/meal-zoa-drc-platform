<template>
  <q-page class="q-pa-sm">
    <q-layout view="hHh Lpr lff" container style="height: 700px" v-if="parameter=='Activity'" class="shadow-2 rounded-borders">
        <q-header elevated class="bg-grey-3">
            <q-toolbar>
                <q-toolbar-title class="text-dark row">
                  <div side></div>{{ codeActivity }} ~ 
                  <div v-html="nameActivity"></div>
                </q-toolbar-title>
            </q-toolbar>
        </q-header>
        <q-page-container>
            <q-page padding>
                <q-markup-table flat bordered>
                    <thead class="bg-grey-1">
                        <tr>
                          <th colspan="8">
                            <q-item-label class="text-h6 text-left">Implementation reports</q-item-label>
                          </th>
                        </tr>
                    </thead>
                    <tbody>
                      <div class="q-pa-md flex row items-start">
                        <q-card v-for="e in executions" :key="e.value" v-if="typeUser=='Program Manager' && e.Mention=='Validated'" class="col-6 my-card" style="overflow: scroll; height: 300px;" bordered>
                          <q-item>
                            <q-item-section>
                              <q-item-label class="text-overline">From {{e.Performer}}</q-item-label>
                              <q-item-label caption>
                                On {{e.Date}}
                              </q-item-label>
                            </q-item-section>

                            <q-item-section side>
                              <div class="col-auto">
                                  <q-btn tag="a" target="_blank" :href="e.Evidence" :title="e.FileName" color="negative" dense icon="attach_file" label="Show evidence">
                                  </q-btn>
                              </div>
                            </q-item-section>
                          </q-item>

                          <q-separator />

                          <q-card-section horizontal>
                            <q-card-section>
                              <q-item-label class="text-bold text-overline">Mention : {{ e.Mention }}</q-item-label>
                              <hr>
                              <q-item-label class="text-bold text-overline">Cost : {{ e.Cost }} USD</q-item-label>
                              <hr>
                              <div v-html="e.Comment"></div>
                              <hr>
                              <q-item-label class="text-bold text-overline">Reference people</q-item-label>
                              <div v-html="e.Reference"></div>
                              

                            </q-card-section>
                            
                            <q-separator vertical />
                            <q-card-actions vertical class="justify-around">
                              <q-btn flat round color="negative" icon="delete" title="Delete report" @click="deleteReport(e.value)" />
                              <q-btn flat round color="accent" icon="reply" title="Give feedback" />
                            </q-card-actions>

                          </q-card-section>
                        </q-card>
                        <q-card v-for="e in executions" :key="e.value" v-if="typeUser=='Project Manager'" class="col-6 my-card" style="overflow: scroll; height: 300px;" bordered>
                          <q-item>
                            <q-item-section>
                              <q-item-label class="text-overline">From {{e.Performer}}</q-item-label>
                              <q-item-label caption>
                                On {{e.Date}}
                              </q-item-label>
                            </q-item-section>

                            <q-item-section side>
                              <div class="col-auto">
                                  <q-btn tag="a" target="_blank" :href="e.Evidence" :title="e.FileName" color="negative" dense icon="attach_file" label="Show evidence">
                                  </q-btn>
                              </div>
                            </q-item-section>
                          </q-item>

                          <q-separator />

                          <q-card-section horizontal>
                            <q-card-section style="width: 95%;">
                              <q-item-label class="text-bold text-overline">Mention : {{ e.Mention }}</q-item-label>
                              <hr>
                              <q-item-label class="text-bold text-overline">Cost : {{ e.Cost }} USD</q-item-label>
                              <hr>
                              <div v-html="e.Comment"></div>
                              <hr>
                              <q-item-label class="text-bold text-overline">Reference people</q-item-label>
                              <div v-html="e.Reference"></div>
                              

                            </q-card-section>
                            
                            <q-separator vertical />
                            <q-card-actions vertical class="justify-around">
                              <q-btn flat v-if="e.Mention!='Validated'" round color="red" icon="favorite" title="Validate report" @click="validateReport(e.value)" />
                              <q-btn flat v-if="e.Mention=='Validated'" round color="red" icon="close" title="Cancel validation" @click="cancelValidation(e.value)" />
                              <q-btn flat round color="negative" icon="delete" title="Delete report" @click="deleteReport(e.value)" />
                              <q-btn flat round color="accent" icon="reply" title="Give feedback" />
                            </q-card-actions>

                          </q-card-section>
                        </q-card>
                      </div>
                    </tbody>
                </q-markup-table>

            </q-page>
        </q-page-container>
    </q-layout>
    <q-layout view="hHh Lpr lff" container style="height: 700px"  v-if="parameter=='Indicator'" class="shadow-2 rounded-borders">
        <q-header elevated class="bg-grey-3">
            <q-toolbar>
                <q-toolbar-title class="text-dark row">
                  <div side></div>Indicator ~ 
                  <div v-html="nameIndicator"></div>
                </q-toolbar-title>
            </q-toolbar>
        </q-header>
        <q-page-container>
            <q-page padding>
                <q-markup-table flat bordered>
                    <thead class="bg-grey-1">
                        <tr>
                          <th colspan="8">
                            <q-item-label class="text-h6 text-left">Achievement reports</q-item-label>
                          </th>
                        </tr>
                    </thead>
                    <tbody>
                      <div class="q-pa-md flex row items-start">
                        <q-card v-for="f in fills" :key="f.value" class="col-6 my-card" style="overflow: scroll; height: 300px;" bordered>
                          <q-item>
                            <q-item-section>
                              <q-item-label class="text-overline">From {{f.Performer}}</q-item-label>
                              <q-item-label caption>
                                On {{f.Date}}
                              </q-item-label>
                            </q-item-section>

                            <q-item-section side>
                              <div class="col-auto">
                                  <q-btn tag="a" v-if="f.FileName!=''" target="_blank" :href="f.Evidence" :title="f.FileName" color="negative" dense icon="attach_file" label="Show evidence">
                                  </q-btn>
                              </div>
                            </q-item-section>
                          </q-item>

                          <q-separator />

                          <q-card-section horizontal>
                            <q-card-section style="width: 95%;">
                              <q-item-label class="text-bold text-overline">Note : {{ f.Note }} </q-item-label>
                              <hr>

                              <q-item-label class="text-bold text-overline">Value achieved ({{ f.Type }}) : {{ f.Achieved }} </q-item-label>
                              <hr>
                              <div v-html="f.Comment"></div>
                              

                            </q-card-section>
                            
                            <q-separator vertical />
                            <q-card-actions vertical class="justify-around">
                              <q-btn flat v-if="f.Note!='Validated'" round color="red" icon="favorite" title="Validate report" @click="validateFill(f.value)" />
                              <q-btn flat v-if="f.Note=='Validated'" round color="red" icon="close" title="Cancel validation" @click="cancelValidationFill(f.value)" />
                              <q-btn flat round color="negative" icon="delete" title="Delete report" @click="deleteFill(f.value)" />
                              <q-btn flat round color="accent" icon="reply" title="Give feedback" />
                            </q-card-actions>

                          </q-card-section>
                        </q-card>
                      </div>
                    </tbody>
                </q-markup-table>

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
      parameter: null,
      idActivity: null,
      codeActivity: null,
      nameActivity: null,
      idIndicator: null,
      nameIndicator: null
  },
  data () {
    return {
        executions: [],
        fills: [],
        userId: this.$session.get(1),
        username: this.$session.get(2),
        typeUser: this.$session.get(3)
    }
  },
  created () {
    this.listExecutions()
    this.listFills()
  },
  methods: {
    listExecutions () {
      axios.get(this.$urlServer + 'executionControllers/listExecutionByActivity.php', {
        params: {
          activityId: this.idActivity
        }
      }).then((dataFront) => {
          this.executions = dataFront.data
      })
    },
    listFills () {
      axios.get(this.$urlServer + 'fillIndicatorControllers/listFillIndicatorByIndicator.php', {
        params: {
          indicatorId: this.idIndicator
        }
      }).then((dataFront) => {
          this.fills = dataFront.data
      })
    },
    validateReport (id) {
        this.$q.dialog({
            title: 'Confirm Validation',
            message: 'Do you really want to validate this report ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'executionControllers/setMention.php', {
                params: {
                  executionId: id,
                  mention: 'Validated'
                }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Report successfully validated !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listExecutions()
            })
        })
    },
    cancelValidation (id) {
        this.$q.dialog({
            title: 'Confirm canceling',
            message: 'Do you really want to unvalidate this report ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'executionControllers/setMention.php', {
                params: {
                  executionId: id,
                  mention: 'Not validated'
                }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Report successfully set to Unvalidated !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listExecutions()
            })
        })
    },
    deleteReport (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this report ? \n Not that this action is irreversible',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'executionControllers/deleteExecution.php', {
              params: {
                executionId: id,
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Report successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listExecutions()
            })
        })
    },

    validateFill (id) {
        this.$q.dialog({
            title: 'Confirm Validation',
            message: 'Do you really want to validate this report ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'fillIndicatorControllers/setNote.php', {
                params: {
                  fillId: id,
                  note: 'Validated'
                }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Report successfully validated !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listExecutions()
            })
        })
    },
    cancelValidationFill (id) {
        this.$q.dialog({
            title: 'Confirm canceling',
            message: 'Do you really want to unvalidate this report ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'fillIndicatorControllers/setNote.php', {
                params: {
                  fillId: id,
                  note: 'Not validated'
                }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Report successfully set to Unvalidated !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listFills()
            })
        })
    },
    deleteFill (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this report ? \n Not that this action is irreversible',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'fillIndicatorControllers/deleteFillIndicator.php', {
              params: {
                fillId: id,
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Report successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listFills()
            })
        })
    }
  },

  components: {
    
  }
}
</script>

<style lang="sass" scoped>
.my-card
</style>
