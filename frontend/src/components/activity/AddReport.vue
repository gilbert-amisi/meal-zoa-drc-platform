<template>
  <q-layout view="hHh Lpr lff" container style="height: 800px; max-width: 1200px; width: 100%;" class="shadow-2 rounded-borders q-pa-sm">
    <q-header elevated class="bg-grey-3">
        <q-toolbar>
            <q-toolbar-title class="text-primary text-h6">{{ codeAct }} {{ nameAct }}</q-toolbar-title>
            <q-space />
            <q-btn flat round dense icon="close" color="red" v-close-popup></q-btn>
        </q-toolbar>
    </q-header>
    <q-page-container>
        <q-page>
          <q-card class="my-card" flat bordered>
            <q-card-section horizontal>
              <q-card-section class="full-width" >
                <q-list class="full-width" bordered separator>
                  <q-item clickable v-ripple>
                    <q-item-label class="text-h6">New implementation report</q-item-label>
                  </q-item>

                  <q-item clickable v-ripple>
                    <q-form class="full-width">
                      <div class="row q-mb-sm">
                        <q-input outlined aria-required="required" ref="date" mask="####-##-##" v-model="date" label="Implementation date" :rules="[ myRule ]" class="col">
                          <template v-slot:append>
                              <q-icon name="event" class="cursor-pointer">
                              <q-popup-proxy ref="qDateProxy">
                                  <q-date v-model="date" mask="YYYY-MM-DD"></q-date>
                              </q-popup-proxy>
                              </q-icon>
                          </template>
                        </q-input>
                      </div>
                      <div class="row q-mb-sm">
                        <q-input outlined :rules="[myRule]" v-model="cost" type="number" ref="cost" label="Implementation cost" class="col" prefix="$">
                        </q-input>   
                      </div>
                      <div class="row q-mb-sm">
                          <q-file outlined :rules="[myRule]" method="POST" accept=".pdf, .doc, .docx, .png, .jpg, .jpeg, documents/*" @rejected="onRejected" 
                            v-model="evidence" label="Attachement as evidence" class="col" name="evidence"
                          >
                          <template v-slot:append>
                            <q-icon name="attach_file" class="cursor-pointer"></q-icon>
                          </template>
                        </q-file>
                      </div>
                      <div class="row q-mb-sm">
                        <q-editor v-model="comment" :rules="[myRule]" ref="comment" min-height="5rem" class="col" placeholder="Comment the report here" />
                      </div>
                      <div class="row q-mb-sm">
                        <q-editor v-model="reference" :rules="[myRule]" ref="reference" min-height="5rem" class="col" placeholder="Reference people" />
                      </div>
    
                      <div align="right">
                          <q-btn icon="send" outline @click="addReport" label="Submit report" color="primary" type="submit" />   
                      </div>
                    </q-form>
                  </q-item>  
                </q-list>
              </q-card-section>

              <q-separator vertical />

              <q-card-section class="full-width">

                <q-list separator class="full-width" bordered>
                  <q-item clickable v-ripple>
                    <q-item-label class="text-h6">Your performance for this activity</q-item-label>
                  </q-item>

                  <q-separator />
                  <div v-for="p in performance" :key="p.value">
                    <q-item-label header class="text-h6">Time consumption</q-item-label>
                    <q-item clickable v-ripple>
                      <q-linear-progress v-if="p.Timing <= 100.00" stripe rounded size="50px" :value="p.Timing/100" color="teal" class="q-mt-sm q-pa-md">
                        <div class="absolute-full flex flex-center">
                          <q-badge color="white" text-color="accent" :label="p.Timing+`%`" />
                        </div>
                      </q-linear-progress>

                      <q-linear-progress v-if="p.Timing >100.00" stripe rounded size="50px" :value="p.Timing/100" color="red" class="q-mt-sm q-pa-md">
                        <div class="absolute-full flex flex-center">
                          <q-badge color="white" text-color="accent" :label="p.Timing+`%`" />
                        </div>
                      </q-linear-progress>
                    </q-item>
                    <q-separator />
                    <q-item-label header class="text-h6">Budget consumption</q-item-label>
                    <q-item clickable v-ripple>
                      <q-linear-progress v-if="p.Budgeting <=100.00" stripe rounded size="50px" :value="p.Budgeting/100" color="accent" class="q-mt-sm q-pa-md">
                      <div class="absolute-full flex flex-center">
                        <q-badge color="white" text-color="accent" :label="p.Budgeting+`%`" />
                      </div>
                    </q-linear-progress>

                    <q-linear-progress v-if="p.Budgeting >100.00" stripe rounded size="50px" :value="p.Budgeting/100" color="red" class="q-mt-sm q-pa-md">
                      <div class="absolute-full flex flex-center">
                        <q-badge color="white" text-color="accent" :label="p.Budgeting+`%`" />
                      </div>
                    </q-linear-progress>
                    </q-item>
                  </div>
                </q-list>
              </q-card-section> 
            </q-card-section>

            <q-separator horizontal />

            <q-card-section>
              <q-markup-table flat bordered separator="cell">
                  <thead class="bg-grey-1">
                    <tr>
                      <th colspan="8">
                        <q-item-label class="text-h6">Reports you have submitted for this activity</q-item-label>
                      </th>
                    </tr>
                      <tr>
                          <th class="text-left">Submission</th>
                          <th class="text-left">Implementation</th>
                          <th class="text-left">Mention</th>
                          <th class="text-left">Cost in $</th>
                          <th class="text-left">Comment</th>
                          <th class="text-left">Reference people</th>
                          <th class="text-center">Evidence</th>
                          <th class="text-center">Actions</th>
                      </tr>
                  </thead>
                  <tbody>
                  <tr v-for="report in reports" :key="report.value" :title="report.comment">
                      <td class="text-left">{{ report.Submission }}</td>
                      <td class="text-left">{{ report.Date }}</td>
                      <td class="text-left">{{ report.Mention }}</td>
                      <td class="text-left">{{ report.Cost }} USD</td>
                      <td class="text-left">
                        <q-btn-dropdown flat dense no-caps icon="info" label="Get comment">
                            <q-list separator bordered>
                                <q-item clickable v-close-popup>
                                <q-item-section>
                                    <q-item-label v-html="report.Comment"></q-item-label>
                                </q-item-section>
                                </q-item>
                            </q-list>
                        </q-btn-dropdown>
                      </td>
                      <td class="text-left" v-html="report.Reference"></td>
                      <td class="text-left">
                        <q-btn tag="a" target="_blank" size="12px" :href="report.Evidence" exact icon="attach_file" color="negative" outline label="Show evidence" no-caps :title="report.FileName">

                        </q-btn>
                      </td>
                      
                      <td class="text-center">
                          <q-btn v-if="report.Mention!='Validated'" flat dense icon="edit" color="primary" title="Improve this report" @click="improveReport(report.value, report.Date, report.Cost, report.FileName, report.Reference, report.Comment)"></q-btn>
                          <q-btn disable v-if="report.Mention == 'Validated'" flat dense icon="edit" color="primary" title="You can not edit this report because it is already validated"></q-btn>
                          <q-btn v-if="report.Mention!='Validated'" @click="deleteReport(report.value)" side flat dense icon="delete" color="negative" title="Delete this report"></q-btn>
                          <q-btn disable v-if="report.Mention == 'Validated'" @click="deleteReport(report.value)" side flat dense icon="delete" color="negative" title="You can not delete this report because it is already validated"></q-btn>
                      </td>
                      
                  </tr>
                  <q-separator></q-separator>
                  </tbody>
                </q-markup-table>
                <q-dialog v-model="showImproveReport" persistent>
                    <improve-report :reportId="reportId" :date="date" :cost="cost" :fileName="fileName" :reference="reference" :comment="comment"></improve-report>
                </q-dialog>
            </q-card-section>
          </q-card>
        </q-page>
    </q-page-container>
  </q-layout>
 
</template>

<script>
import axios from 'axios'

export default {
  props: ['idAssignment', 'codeAct', 'nameAct'],
  data () {
    const addReport = () => {
      var frm = new FormData()
      frm.append('assignmentId', this.idAssignment)
      frm.append('date', this.date)
      frm.append('cost', this.cost)
      frm.append('evidence', this.evidence)
      frm.append('reference', this.reference)
      frm.append('comment', this.comment)
      if (this.$refs.date.value !== null && this.$refs.cost.value !== null) {
        axios.post(this.$urlServer + 'executionControllers/addExecution.php', frm, {
          header: {
            'content-Type': 'multipart/form-data'
          }
        }).then((res) => {
          this.$q.dialog({
            title: 'Notification',
            message: 'Report successfuly submitted',
            ok: {
              push: true
            },
            cancel: {
              color: 'negative'
            },
            persistent: true
          })
        })
      } else {
        this.$q.dialog({
          title: 'Error',
          message: 'Data fill error!',
          ok: {
            push: true
          },
          cancel: {
            color: 'negative'
          },
          persistent: true
        })
      }
    }
    return {
      addReport,
      reportId: null,
      date: null,
      cost: null,
      reference: null,
      comment: null,
      evidence: null,
      fileName: null,
      reports: [],
      performance: [],
      splitterModel: 50,
      showImproveReport: false,
      
    }
  },
  created () {
      this.listReports()
      this.getPerformance()
  },
  methods: {
    myRule (val) {
      return new Promise((resolve, reject) => {
        setTimeout(() => {
          resolve(!!val || '* Required')
        }, 500)
      })
    },
    listReports () {
      axios.get(this.$urlServer + 'executionControllers/listExecution.php', {
        params: {
          assignmentId: this.idAssignment
        }
      }).then((dataFront) => {
          this.reports = dataFront.data
      })
    },
    getPerformance () {
      axios.get(this.$urlServer + 'executionControllers/assignmentPerfomency.php', {
        params: {
          assignmentId: this.idAssignment
        }
        }).then((dataFront) => {
            this.performance = dataFront.data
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
            this.listReports()
            })
        })
      },
      improveReport (reportId, date, cost, fileName, reference, comment) {
      this.reportId = reportId
      this.date = date
      this.cost = cost
      this.fileName = fileName
      this.reference = reference
      this.comment = comment
      this.showImproveReport = true
    }
  },
  components: {
    'improve-report': require('components/activity/ImproveReport.vue').default
  }
}
</script>

<style lang="sass" scoped>
</style>
