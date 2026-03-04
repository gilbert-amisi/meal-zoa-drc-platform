<template>
    <q-page class="q-pa-sm">
        <q-layout view="hHh Lpr lff" container style="height: 700px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                    <q-toolbar-title class="text-dark">{{ this.codeProduct }} : Timeline of activities</q-toolbar-title>
                    <q-space />
                    <q-btn side color="primary" icon-right="archive" label="Add new Activity" no-caps  @click="showAddActivity = true"/>
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page padding>

                  <q-markup-table flat bordered separator="cell">
                    <thead class="bg-grey-2">
                      <tr>
                        <th class="text-left">Code & Designation</th>
                        <th class="text-left">Status</th>
                        <th class="text-left">Start date</th>
                        <th class="text-left">End date</th>
                        <th class="text-right">Budget ($ or £)</th>
                        <th class="text-center" style="width: 12%;">Assigning</th>
                        <th class="text-center" style="width: 12%;">Monitoring</th>
                        <th class="text-center">Actions</th>
                      </tr>
                    </thead>
                      <tbody class="bg-white">
                        <tr v-for="activity in activities" :key="activity.value">
                          <td class="text-left">
                            <q-btn-dropdown flat dense no-caps :label="activity.label">
                              <q-list separator bordered>
                                  <q-item clickable v-close-popup>
                                  <q-item-section>
                                    <div v-html="activity.Name"></div>
                                  </q-item-section>
                                  </q-item>
                              </q-list>
                            </q-btn-dropdown>
                            
                          </td>
                          <td class="text-left">{{ activity.Status }}</td>
                          <td class="text-left">{{ activity.Start }}</td>
                          <td class="text-left">{{ activity.End }}</td>
                          <td class="text-right">{{ activity.Budget }}</td>
                          <td class="text-center">
                            <q-btn @click="assignActivity(activity.value, activity.label,  activity.Name, activity.Start, activity.End, activity.Budget, activity.ProjectId)" no-caps dense icon="share" size="12px" color="accent" label="Share with IP" title="Share activity with implementors"></q-btn>
                          </td>
                          <td class="text-center">
                            <q-btn @click="routeExecution(activity.value, activity.label,  activity.Name, 'Activity')" outline dense icon="attach_file" color="negative" size="12px" no-caps title="View reports of this activity" label="Show reports"></q-btn>
                          </td>
                          <td class="text-center">
                            <q-btn @click="closeActivity(activity.value)" v-if="activity.Status=='Ongoing' || activity.Status=='Active' || activity.Status=='In progress'" flat dense color="red" icon="close" title="Close Activity" />
                            <q-btn @click="launchActivity(activity.value)" v-if="activity.Status=='Not launched' || activity.Status=='Closed'" flat dense color="accent" icon="refresh" title="Launch activity" />
                            <q-btn @click="editActivity(activity.value, activity.label, activity.Name, activity.Start, activity.End, activity.Budget)" flat dense icon="edit" color="primary" title="Edit activity"></q-btn>
                            <q-btn @click="deleteActivity((activity.value))" side flat dense icon="delete" color="negative" title="Delete activity"></q-btn>
                          </td>
                        </tr>
                        
                      </tbody>

                  </q-markup-table>

                    <!-- Forme de table -->

                    <q-dialog v-model="showAddActivity" persistent>
                        <add-activity :idProduct="idProduct" :codeProduct="codeProduct"></add-activity>
                    </q-dialog>
                    <q-dialog v-model="showEditActivity" persistent>
                        <edit-activity :idAct="idAct" :codeAct="codeAct" :nameAct="nameAct" :startAct="startAct" :endAct="endAct" :budgetAct="budgetAct"></edit-activity>
                    </q-dialog>
                    <q-dialog v-model="showAssignActivity" persistent>
                        <assign-activity :idAct="idAct" :codeAct="codeAct" :nameAct="nameAct" :startAct="startAct" :endAct="endAct" :budgetAct="budgetAct" :idProject="idProject"></assign-activity>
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
        idProduct: null,
        codeProduct: null,
        getActivity: null
    },
  data () {
    return {
        showAddActivity: false,
        showAssignActivity: false,
        showEditActivity: false,
        activities: [],
        selected: [],
        idAct: null,
        codeAct: null,
        nameAct: null,
        startAct: null,
        endAct: null,
        budgetAct: null,
        idProject: null,
        progress1: 0.3
    }
  },
  created () {
    this.listActivities()
  },
  methods: {
    listActivities () {
      axios.get(this.$urlServer + 'activityControllers/listActivity.php', {
        params: {
            productId: this.idProduct
        }
      }).then((dataFront) => {
        this.activities = dataFront.data
      })
    },
    routeExecution (val, code, name, parameter) {
        this.getActivity(val, code, name, parameter)
        this.$router.push('/monitoring')
    },
    assignActivity (id, code, name, start, end, budget, idProject) {
      this.idAct = id
      this.codeAct = code
      this.nameAct = name
      this.startAct = start
      this.endAct = end
      this.budgetAct = budget
      this.idProject = idProject
      this.showAssignActivity = true
    },
    editActivity (id, code, name, start, end, budget) {
      this.idAct = id
      this.codeAct = code
      this.nameAct = name
      this.startAct = start
      this.endAct = end
      this.budgetAct = budget
      this.showEditActivity = true
    },

    launchActivity (id) {
        this.$q.dialog({
            title: 'Confirm Launching',
            message: 'Do you really want to launch this activity ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'activityControllers/changeStatus.php', {
                params: {
                  activityId: id,
                    status: 'In progress'
                }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Activity successfully launched !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listActivities()
            })
        })
    },
    closeActivity (id) {
        this.$q.dialog({
            title: 'Confirm Closing',
            message: 'Do you really want to close this activity ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'activityControllers/changeStatus.php', {
              params: {
                  activityId: id,
                  status: 'Closed'
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Activity successfully closed !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listActivities()
            })
        })
    },
    deleteActivity (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this activity ? \n Not that activity deletion includes deletion of all reports related',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'activityControllers/deleteActivity.php', {
              params: {
                activityId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Activity successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listActivities()
            })
        })
    }
  },

  components: {
    'add-activity': require('components/activity/AddActivity.vue').default,
    'edit-activity': require('components/activity/EditActivity.vue').default,
    'assign-activity': require('components/activity/AssignActivity.vue').default
  }
}
</script>
