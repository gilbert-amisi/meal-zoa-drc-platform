<template>
    <q-page class="q-pa-sm">
        <q-layout view="hHh Lpr lff" container style="height: 700px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                <q-toolbar-title class="text-dark">PROJECT {{ this.codeProject }}: PANEL OF SPECIFIC OBJECTIVES</q-toolbar-title>
                <q-space />
                <q-btn outline dense label="Add new specific objective" icon="add" color="primary" @click="showAddGoal = true"></q-btn>
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page padding>
                    <q-markup-table flat bordered separator="cell">
                        <thead class="bg-grey-1">
                            <tr>
                                <th class="text-left">Code & Designation</th>
                                <th class="text-center">Indicators panel</th>
                                <th class="text-center">Results (Outcomes)</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr v-for="goal in goals" :key="goal.value">
                            <td class="text-left row">
                                <div side>{{ goal.label }} ~ </div>
                                <div v-html="goal.Name"></div>
                            </td>
                            <td class="text-center">
                                <q-btn dense icon="flag" color="white" text-color="accent" label="Set Indicators" title="Show indicators of this specific objective" @click="routeIndicator(goal.value, goal.label, 'Specific objective')">
                                </q-btn>
                            </td>
    
                            <td class="text-center">
                                <q-btn dense icon="room_service" color="white" text-color="accent" @click="routeResult(goal.value, goal.label, 'Specific objective')" label="Set Results">
                                </q-btn>
                            </td>
                            <td class="text-center">
                                <q-btn @click="editGoal(goal.value, goal.label, goal.Name)" flat dense icon="edit" color="primary" title="Edit this specific objective"></q-btn>
                                <q-btn @click="deleteGoal(goal.value)" side flat dense icon="delete" color="negative" title="Delete this specific objective"></q-btn>
                            </td>
                        </tr>
                        <q-separator></q-separator>
                        </tbody>
                    </q-markup-table>
                    <q-dialog v-model="showAddGoal" persistent>
                        <add-goal :idProject="idProject" :codeProject="codeProject"></add-goal>
                    </q-dialog>
                    <q-dialog v-model="showEditGoal" persistent>
                        <edit-goal :idGoal="idGoal" :codeGoal="codeGoal" :nameGoal="nameGoal"></edit-goal>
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
        getGoal: null,
        idProject: null,
        codeProject: null
    },
  data () {
    return {
        showAddGoal: false,
        showEditGoal: false,
        idGoal: null,
        codeGoal: null,
        nameGoal: null,
        goals: [],
    }
  },
  created () {
    this.listGoals()
  },
  methods: {
    listGoals () {
      axios.get(this.$urlServer + 'specificGoalControllers/listSpecificGoal.php', {
        params: {
            projectId: this.idProject
        }
      }).then((dataFront) => {
        this.goals = dataFront.data
      })
    },
    routeResult (val, code, parameter) {
        this.getGoal(val, code, parameter)
        this.$router.push('/result')
    },
    routeIndicator (val, code, parameter) {
        this.getGoal(val, code, parameter)
        this.$router.push('/indicator')
    },
    editGoal (id, code, name) {
      this.idGoal = id
      this.codeGoal = code
      this.nameGoal = name
      this.showEditGoal = true
    },
    deleteGoal (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this specific objective ?' + '\n' + 'Not that specific objective deletion includes deletion of all results and indicators related',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'specificGoalControllers/deleteSpecificGoal.php', {
              params: {
                specificGoalId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Specific objective successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listGoals()
            })
        })
    }
  },

  components: {
    'add-goal': require('components/goal/AddGoal.vue').default,
    'edit-goal': require('components/goal/EditGoal.vue').default
  }
}
</script>
