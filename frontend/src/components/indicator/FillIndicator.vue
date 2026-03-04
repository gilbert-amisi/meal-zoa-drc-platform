<template>
  <q-layout view="hHh Lpr lff" container style="height: 800px; max-width: 1200px; width: 100%;" class="shadow-2 rounded-borders q-pa-sm">
    <q-header elevated class="bg-grey-3">
        <q-toolbar>
            <q-toolbar-title class="text-primary text-h6">Indicator : {{ nameIndicator }}</q-toolbar-title>
            <q-space />
            <q-btn flat round dense icon="close" color="red" v-close-popup></q-btn>
        </q-toolbar>
    </q-header>
    <q-page-container>
        <q-page>
          <q-card class="my-card" flat bordered>
            <q-card-section horizontal>
              <q-card-section class="full-width">
                <q-list class="full-width" bordered separator>
                  <q-item clickable v-ripple>
                    <q-item-label class="text-h6">Fill in indicator</q-item-label>
                  </q-item>

                  <q-item clickable v-ripple>
                    <q-form class="full-width">
                      <div class="row q-mb-sm" v-if="typeIndicator!='Percentage'">
                        <q-input outlined :rules="[myRule]" v-model="value" type="number" ref="value" label="Target achieved" class="col">
                        </q-input>   
                      </div>
                      <div class="row q-mb-sm" v-if="typeIndicator =='Percentage'">
                        <q-input prefix="%"  mask="##.##"
                          hint="Mask: ##.##" outlined :rules="[myRule]" v-model="value" ref="value" label="Target achieved" class="col">
                        </q-input>   
                      </div>
                      <div class="row q-mb-sm">
                        <q-select :options="datasources" outlined :rules="[myRule]" v-model="datasource" ref="datasource" label="Sources of data"
                          use-input use-chips input-debounce="0" @new-value="createSource" multiple
                          class="col" emit-value 
                        >
                        </q-select>
                      </div>
                      <div class="row q-mb-sm">
                          <q-file outlined method="POST" accept=".pdf, .doc, .docx, .png, .jpg, .jpeg, documents/*" @rejected="onRejected" 
                            v-model="evidence" label="Attachement as evidence" class="col" name="evidence"
                          >
                          <template v-slot:append>
                            <q-icon name="attach_file" class="cursor-pointer"></q-icon>
                          </template>
                        </q-file>
                      </div>
                      <div class="row q-mb-sm">
                        <q-editor v-model="comment" :rules="[myRule]" ref="comment" min-height="7rem" class="col" placeholder="Comment the report here" />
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
                <q-list class="full-width" bordered separator>
                  <q-item clickable v-ripple>
                    <q-item-label class="text-h6">Your performance for this indicator</q-item-label>
                  </q-item>
                  <q-separator />

                  <div v-for="p in performance" :key="p.value">
                    <q-item-label header class="text-h6">Indicator achievement</q-item-label>
                    <q-item clickable v-ripple>
                      <q-linear-progress v-if="p.Achievement<=100.00" stripe rounded size="50px" :value="p.Achievement/100" color="accent" class="q-pa-md">
                      <div class="absolute-full flex flex-center">
                        <q-badge color="white" text-color="accent" :label="p.Achievement+`%`" />
                      </div>
                    </q-linear-progress>

                    <q-linear-progress v-if="p.Achievement > 100.00" stripe rounded size="50px" :value="p.Achievement/100" color="orange" class="q-mt-sm">
                      <div class="absolute-full flex flex-center">
                        <q-badge color="white" text-color="accent" :label="p.Achievement+`%`" />
                      </div>
                    </q-linear-progress>
                    </q-item>
                    <q-separator />
                    <q-item-label header class="text-h6">Time consuption</q-item-label>
                    <q-item clickable v-ripple>
                      <q-linear-progress v-if="p.Timing < 100.00" stripe rounded size="50px" :value="p.Timing/100" color="teal" class="q-mt-sm q-pa-md">
                        <div class="absolute-full flex flex-center">
                          <q-badge color="white" text-color="accent" :label="p.Timing+`%`" />
                        </div>
                      </q-linear-progress>

                      <q-linear-progress v-if="p.Timing > 100.00" stripe rounded size="50px" :value="p.Timing/100" color="negative" class="q-mt-sm q-pa-md">
                        <div class="absolute-full flex flex-center">
                          <q-badge color="white" text-color="accent" :label="p.Timing+`%`" />
                        </div>
                      </q-linear-progress>
                    </q-item>
                  
                </div>

                </q-list>
               
              </q-card-section> 
            </q-card-section>

            <q-separator />

            <q-card-seection>
              <q-markup-table flat bordered separator="cell">
                  <thead class="bg-grey-1">
                    <tr>
                      <th colspan="7">
                        <q-item-label class="text-h6">Reports you have submitted for this indicator</q-item-label>
                      </th>
                    </tr>
                      <tr>
                          <th class="text-left">Submission Date</th>
                          <th class="text-left">Target Achieved</th>
                          <th class="text-left">Data sources</th>
                          <th class="text-left">Your Comment</th>
                          <th class="text-left">Evidence</th>
                          <th class="text-left">Mention</th>
                          <th class="text-center">Actions</th>
                      </tr>
                  </thead>
                  <tbody>
                  <tr v-for="report in reports" :key="report.Id">
                      <td class="text-left">{{ report.Date }}</td>
                      <td class="text-left">{{ report.Target }}</td>
                      <td class="text-left">{{ report.Datasource }}</td>
                      <td class="text-left">
                        <q-btn-dropdown flat dense no-caps icon="info" label="Show comment">
                            <q-list separator bordered>
                                <q-item clickable v-close-popup>
                                <q-item-section>
                                    <q-item-label v-html="report.Comment"></q-item-label>
                                </q-item-section>
                                </q-item>
                            </q-list>
                        </q-btn-dropdown>
                      </td>
                      <td class="text-left">
                        <q-btn tag="a" target="_blank" size="12px" :href="report.Evidence" exact icon="attach_file" color="negative" outline label="Show evidence" no-caps :title="report.FileName">

                        </q-btn>
                      </td>
                      <td class="text-left">{{ report.Note }}</td>
                      
                      <td class="text-center">
                          <q-btn v-if="report.Note!='Validated'" flat dense icon="edit" color="primary" title="Improve this report" @click="improveReport(report.Id, report.Target, report.FileName, report.Datasource, report.Comment)"></q-btn>
                          <q-btn disable v-if="report.Note == 'Validated'" flat dense icon="edit" color="primary" title="You can not edit this report because it is already validated"></q-btn>
                          <q-btn v-if="report.Note!='Validated'" @click="deleteReport(report.value)" side flat dense icon="delete" color="negative" title="Delete this report"></q-btn>
                          <q-btn disable v-if="report.Note == 'Validated'" @click="deleteReport(report.value)" side flat dense icon="delete" color="negative" title="You can not delete this report because it is already validated"></q-btn>
                      </td>
                      
                  </tr>
                  </tbody>
                </q-markup-table>
                <q-dialog v-model="showUpdateReport" persistent>
                    <update-report :reportId="reportId" :value="value" :fileName="fileName" :datasource="datasource" :comment="comment" :typeIndicator="typeIndicator"></update-report>
                </q-dialog>
            </q-card-seection>
          </q-card>
        </q-page>
    </q-page-container>
  </q-layout>
 
</template>

<script>
import axios from 'axios'
const sourcesOptions = ['Baseline', 'Midline', 'Endline', 'Routine activities']
export default {
  props: ['idIndicator', 'nameIndicator', 'typeIndicator'],
  data () {
    const addReport = () => {
      var frm = new FormData()
      frm.append('assignIndicatorId', this.idIndicator)
      frm.append('value', this.value)
      frm.append('evidence', this.evidence)
      frm.append('datasource', this.datasource)
      frm.append('comment', this.comment)
      if (this.$refs.value.value !== null) {
        axios.post(this.$urlServer + 'fillIndicatorControllers/addFillIndicator.php', frm, {
          header: {
            'content-Type': 'multipart/form-data'
          }
        }).then((res) => {
          this.$q.dialog({
            title: 'Notification',
            message: this.datasource,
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
    const datasources = sourcesOptions
    return {
      addReport,
      showUpdateReport: false,
      value: null,
      datasource: null,
      comment: null,
      evidence: null,
      reports: [],
      performance: [],
      datasources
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
      axios.get(this.$urlServer + 'fillIndicatorControllers/listFillIndicator.php', {
        params: {
          assignIndicatorId: this.idIndicator
        }
      }).then((dataFront) => {
          this.reports = dataFront.data
      })
    },
    getPerformance () {
      axios.get(this.$urlServer + 'fillIndicatorControllers/indicatorPerformency.php', {
        params: {
          assignIndicatorId: this.idIndicator
        }
        }).then((dataFront) => {
            this.performance = dataFront.data
        })
    },
    createSource (val, done) {
        if (val.length > 0) {
            if (!sourcesOptions.includes(val)) {
                sourcesOptions.push(val)
            }
            done(val, 'toggle')
        }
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
            this.listReports()
            })
        })
      },
      improveReport (reportId, value, fileName, datasource, comment) {
      this.reportId = reportId
      this.value = value
      this.fileName = fileName
      this.datasource = datasource
      this.comment = comment
      this.showUpdateReport = true
    }
  },
  components: {
    'update-report': require('components/indicator/UpdateReport.vue').default
  }
}
</script>

<style lang="sass" scoped>
</style>
