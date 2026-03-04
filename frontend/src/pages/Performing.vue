<template>
    <q-page class="q-pa-sm">
        <q-layout view="hHh Lpr lff" container style="height: 700px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                    <q-toolbar-title class="text-primary">YOUR ASSIGNMENTS</q-toolbar-title>
                    <q-space />
                    <q-tabs v-model="tab" shrink inline-label>
                    <q-tab name="activities" label="Activities" icon="share" class="text-negative"/>
                    <q-tab name="indicators" label="Indicators" icon="flag" class="text-accent" />
                    <q-tab name="testimonials" label="Testimonials" icon="handshake" class="text-teal" />
                </q-tabs>
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page>
                    <q-tab-panels v-model="tab" animated>
                        <q-tab-panel name="activities">
                            <q-markup-table flat bordered separator="cell">
                                <thead class="bg-grey-1">
                                    <tr>
                                        <th colspan="13">
                                        <q-item-label class="text-h6 text-left">Activities to perform</q-item-label>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-left">Activity Details</th>
                                        <th class="text-left">Status</th>
                                        <th class="text-left">Phase</th>
                                        <th class="text-left">Start Date</th>
                                        <th class="text-left">End Date</th>
                                        <th class="text-left">Budget in $</th>
                                        <th class="text-left">Province</th>
                                        <th class="text-left">Implementation area</th>
                                        <th class="text-center">Reports submission</th>
                                        <th class="text-center">Instructions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tr v-for="assignment in assignments" :key="assignment.value" v-if="assignment.User==userId">
                                    <td class="text-left">
                                        <q-btn-dropdown flat dense no-caps :label="assignment.Codeactivity">
                                            <q-list separator bordered>
                                                <q-item clickable v-close-popup>
                                                  <q-item-section>
                                                    <q-item-label v-html="assignment.Nameactivity"></q-item-label>
                                                  </q-item-section>
                                                  <q-item-section side>
                                                    <q-item-label>{{ assignment.Codeactivity }}</q-item-label>
                                                  </q-item-section>
                                                </q-item>

                                                <q-item clickable v-close-popup>
                                                  <q-item-section>
                                                    <q-item-label v-html="assignment.Nameproduct"></q-item-label>
                                                </q-item-section>
                                                  <q-item-section side>
                                                    <q-item-label>{{ assignment.Codeproduct }}</q-item-label>  
                                                  </q-item-section>
                                                  </q-item>

                                                <q-item clickable v-close-popup>
                                                  <q-item-section>  
                                                    <q-item-label v-html="assignment.Nameresult"></q-item-label>
                                                  </q-item-section>
                                                  <q-item-section side>
                                                    <q-item-label>{{ assignment.Coderesult }}</q-item-label>  
                                                  </q-item-section>
                                                </q-item>

                                                <q-item clickable v-close-popup>
                                                  <q-item-section>
                                                    <q-item-label v-html="assignment.Namesg"></q-item-label>
                                                    
                                                  </q-item-section>
                                                  <q-item-section side>
                                                    <q-item-label>{{ assignment.Codesg }}</q-item-label>
                                                  </q-item-section>
                                                </q-item>

                                                <q-item clickable v-close-popup>
                                                  <q-item-section>
                                                    <q-item-label>{{ assignment.Nameproject }}</q-item-label>
                                                  </q-item-section>
                                                  <q-item-section side>
                                                    <q-item-label>Project {{ assignment.Codeproject }}</q-item-label>
                                                  </q-item-section>
                                                </q-item>
                                            </q-list>
                                        </q-btn-dropdown>
                                    </td>
                                    <td class="text-left">{{ assignment.Status }}</td>
                                    <td class="text-left">{{ assignment.Phase }}</td>
                                    <td class="text-left">{{ assignment.Start }}</td>
                                    <td class="text-left">{{ assignment.End }}</td>
                                    <td class="text-left">{{ assignment.Budget }} USD</td>
                                    <td class="text-left">{{ assignment.Province }}</td>
                                    <td class="text-left">{{ assignment.Area }} {{ assignment.Areatype }}</td>
                                    <td class="text-center">
                                      <q-btn dense no-caps icon="edit" color="white" text-color="primary" label="Manage reports" title="Report this activity" @click="addReport(assignment.value, assignment.Codeactivity, assignment.Nameactivity)"></q-btn>
                                    </td>
                                    <td class="text-center">
                                        <q-btn-dropdown flat dense no-caps icon="info" label="Show instructions">
                                            <q-list separator bordered>
                                                <q-item clickable v-close-popup>
                                                <q-item-section>
                                                    <q-item-label v-html="assignment.Instruction"></q-item-label>
                                                </q-item-section>
                                                </q-item>
                                            </q-list>
                                        </q-btn-dropdown>
                                    </td>
                                </tr>
                                <q-separator></q-separator>
                                </tbody>
                            </q-markup-table>
                        </q-tab-panel>

                        <q-tab-panel name="indicators">
                            <q-markup-table flat bordered separator="cell">
                                <thead class="bg-grey-1">
                                    <tr>
                                        <th colspan="12">
                                        <q-item-label class="text-h6 text-left">Indicators to fill in</q-item-label>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">Project</th>
                                        <th class="text-left">Phase</th>
                                        <th class="text-left">Indicator's name</th>
                                        <th class="text-left">Type of value</th>
                                        <th class="text-left">Start Date</th>
                                        <th class="text-left">End Date</th>
                                        <th class="text-left">Target expected</th>
                                        <th class="text-left">Province</th>
                                        <th class="text-left">Implementation area</th>
                                        <th class="text-center">Submissions</th>
                                        <th class="text-center">Instructions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tr v-for="indicator in indicators" :key="indicator.value" v-if="indicator.User==userId">
                                    <td class="text-left">
                                      <q-btn-dropdown flat dense no-caps icon="info" :label="indicator.Codeproject">
                                            <q-list separator bordered>
                                                <q-item clickable v-close-popup>
                                                  <q-item-section>
                                                      <q-item-label v-html="indicator.Titleproject"></q-item-label>
                                                  </q-item-section>
                                                </q-item>
                                            </q-list>
                                        </q-btn-dropdown>
                                    
                                    </td>
                                    <td class="text-left">{{ indicator.Phase }}</td>
                                    <td class="text-left">{{ indicator.Nameindicator }}</td>
                                    <td class="text-left">{{ indicator.Typeindicator }}</td>
                                    <td class="text-left">{{ indicator.Start }}</td>
                                    <td class="text-left">{{ indicator.End }}</td>
                                    <td class="text-center" v-if="indicator.Typeindicator=='Percentage'">{{ indicator.Target }} %</td>
                                    <td class="text-center" v-if="indicator.Typeindicator!='Percentage'">{{ indicator.Target }}</td>
                                    <td class="text-left">{{ indicator.Province }}</td>
                                    <td class="text-left">{{ indicator.Area }} {{ indicator.Areatype }}</td>
                                    <td class="text-center">
                                        <q-btn outline dense no-caps icon="edit" color="primary" label="Manage reports" title="Report this activity" @click="fillIndicator(indicator.value, indicator.Nameindicator, indicator.Typeindicator)"></q-btn>
                                    </td>
                                    <td class="text-center">
                                        <q-btn-dropdown flat dense no-caps icon="info" label="Get instructions">
                                            <q-list separator bordered>
                                                <q-item clickable v-close-popup>
                                                <q-item-section>
                                                    <q-item-label v-html="indicator.Instruction"></q-item-label>
                                                </q-item-section>
                                                </q-item>
                                            </q-list>
                                        </q-btn-dropdown>
                                    </td>
                                    
                                </tr>
                                <q-separator></q-separator>
                                </tbody>
                            </q-markup-table>
                        </q-tab-panel>

                        <q-tab-panel name="testimonials">
                            <q-markup-table flat bordered separator="cell">
                                <thead class="bg-grey-1">
                                    <tr>
                                        <th colspan="12">
                                            <div class="row no-wrap items-center">

                                                <div class="text-h6 q-ml-md">Testimonials reports you have submitted</div>
                                                <q-space></q-space>
                                                    <q-btn dense icon="edit" outline color="primary" label="Add new testimony"  @click="showAddTestimony = true"></q-btn>
                                                </div>
                                        
                                        </th>
                                    </tr>
                                    
                                </thead>
                                <tbody>
                                  <div class="q-pa-md row items-start q-gutter-md">
                                    <q-card class="my-card" v-for="t in testimonials" :key="t.value" v-if="t.Sender==userId" flat bordered>
                                        <q-item>
                                            <q-item-section avatar>
                                            <q-avatar>
                                                <q-icon v-if="t.Type=='Success History'" name="favorite" size="36px" color="red"></q-icon>
                                                <img v-if="t.Type=='Complaint'" src="https://cdn.quasar.dev/img/boy-avatar.png" />
                                                <q-icon v-if="t.Type=='Lesson Learned' || t.Type=='Recommendation' || t.Type=='Other'" name="note" size="36px" color="light-blue"></q-icon>
                                            </q-avatar>
                                            </q-item-section>

                                            <q-item-section>
                                            <div class="text-overline text-bold">{{t.Type}} in {{t.Project}}</div>
                                            <q-item-label caption>
                                              Repported by {{t.Performer}} on {{ t.Date }}
                                            </q-item-label>
                                            </q-item-section>
                                            <q-item-section side>
                                            <div class="col-auto">
                                        <q-btn color="grey-7" round flat icon="more_vert">
                                        <q-menu cover auto-close>
                                            <q-list>
                                                <q-item clickable v-ripple @click="deleteTestimony(t.value)">
                                                  <q-item-section side>
                                                    <q-icon name="delete" color="negative"></q-icon>
                                                  </q-item-section>
                                                  <q-item-section>Delete testimony</q-item-section>
                                                </q-item>
                                            </q-list>
                                        </q-menu>
                                        </q-btn>
                                    </div>
                                            </q-item-section>

                                        </q-item>

                                        <q-separator />

                                        <q-card-section horizontal>
                                            <q-card-section v-html="t.Comment">
                                           
                                            </q-card-section>

                                        </q-card-section>

                                        <q-separator />

                                        <q-card-actions>
                                            <q-btn flat dense color="primary" icon="place" class="text-overline">
                                            {{t.Province}}, {{t.Area}}
                                            </q-btn>
                                            
                                            <q-space />
                                            <div align="center">
                                                <q-btn v-if="t.Typeevidence=='Image'" tag="a" target="_blank" :href="t.Evidence" exact icon="image" color="negative" outline label="Show image" no-caps :title="t.FileName"></q-btn>
                                                <q-btn v-if="t.Typeevidence=='Video'" tag="a" target="_blank" :href="t.Evidence" exact icon="live_tv" color="negative" outline label="Play video" no-caps :title="t.FileName"></q-btn>
                                                <q-btn v-if="t.Typeevidence=='Audio'" tag="a" target="_blank" :href="t.Evidence" exact icon="live_tv" color="negative" outline label="Play audio" no-caps :title="t.FileName"></q-btn>
                                                <q-btn v-if="t.Typeevidence=='Document'" tag="a" target="_blank" :href="t.Evidence" exact icon="attach_file" color="negative" outline label="Show document" no-caps :title="t.FileName"></q-btn>
                                            </div>
                                            
                                        </q-card-actions>
                                    </q-card>

                                  </div>
                                
                                </tbody>
                            </q-markup-table>
                        </q-tab-panel>
                    </q-tab-panels>
                    
                    <q-dialog v-model="showAddReport" persistent>
                        <add-report :idAssignment="idAssignment" :codeAct="codeAct" :nameAct="nameAct" :idProject="idProject"></add-report>
                    </q-dialog>
                    <q-dialog v-model="showFillIndicator" persistent>
                        <fill-indicator :idIndicator="idIndicator" :nameIndicator="nameIndicator" :typeIndicator="typeIndicator" :idProject="idProject"></fill-indicator>
                    </q-dialog>
                    <q-dialog v-model="showAddTestimony" persistent>
                        <add-testimony></add-testimony>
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
  data () {
    return {
        tab: 'activities',
        showAddReport: false,
        showFillIndicator: false,
        showAddTestimony: false,
        idAssignment: null,
        codeAct: null,
        nameAct: null,
        idProject: null,
        assignments: [],
        idIndicator: null,
        nameIndicator: null,
        typeIndicator: null,
        indicators: [],
        testimonials: [],
        userId: this.$session.get(1),
        username: this.$session.get(2),
        typeUser: this.$session.get(3)
    }
  },
  created () {
    this.listAssignments()
    this.listIndicators()
    this.listTestimonials()
  },
  methods: {
    listAssignments () {
      axios.get(this.$urlServer + 'otherControllers/listAssignmentByPerformer.php', {
      }).then((dataFront) => {
        this.assignments = dataFront.data
      })
    },
    listIndicators() {
      axios.get(this.$urlServer + 'otherControllers/listAssignIndicatorByPerformer.php', {
      }).then((dataFront) => {
        this.indicators = dataFront.data
      })
    },
    listTestimonials() {
      axios.get(this.$urlServer + 'testimonyControllers/listTestomonyByPerformer.php', {
      }).then((dataFront) => {
        this.testimonials = dataFront.data
      })
    },
    addReport (id, code, name) {
      this.idAssignment = id
      this.codeAct = code
      this.nameAct = name
      this.showAddReport = true
    },
    fillIndicator (id, name, type, idProjet) {
      this.idIndicator= id,
      this.nameIndicator= name,
      this.typeIndicator= type,
      this.idProject=idProjet
      this.showFillIndicator = true
    },
    deleteTestimony (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this testimony ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'testimonyControllers/deleteTestimony.php', {
              params: {
                testimonyId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Testimoniy successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listTestimonials()
            })
        })
    }
  },

  components: {
    'add-report': require('components/activity/AddReport.vue').default,
    'fill-indicator': require('components/indicator/FillIndicator.vue').default,
    'add-testimony': require('components/testimony/AddTestimony.vue').default
  }
}
</script>

<style lang="sass" scoped>
.my-card
  width: 48%
  height: 250px
</style>
