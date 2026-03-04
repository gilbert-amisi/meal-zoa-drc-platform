<template>
    <q-page class="q-pa-sm">
        <q-layout view="hHh Lpr lff" container style="height: 700px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                <q-toolbar-title class="text-primary">PROJECT {{ this.codeProject }}: PHASES CONFIGURATIONS</q-toolbar-title>
                <q-space />
                <q-btn outline dense label="Add new phase" icon="add" color="primary" @click="showAddPhase = true"></q-btn>
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page padding>
                    <q-markup-table flat bordered separator="cell">
                        <thead class="bg-grey-1">
                            <tr>
                                <th class="text-left">Designation</th>
                                <th class="text-left">Start date</th>
                                <th class="text-left">End date</th>
                                <th class="text-left">Status</th>
                                <th class="text-center">Enable/Disable</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr v-for="phase in phases" :key="phase.value">
                            <td class="text-left">{{ phase.label }}</td>
                            <td class="text-left">{{ phase.Start }}</td>
                            <td class="text-left">{{ phase.End }}</td>
                            <td class="text-left">{{ phase.Status }}</td>
                            <td class="text-center">
                                <q-btn @click="disablePhase(phase.value)" v-if="phase.Status=='Active'" dense no-caps icon="close" label="Close phase" color="orange" title="Close this phase"></q-btn>
                                <q-btn @click="enablePhase(phase.value)" v-if="phase.Status=='Closed'" dense no-caps icon="refresh" label="Enable phase" color="accent" title="Enable this phase"></q-btn>
                            </td>
                            <td class="text-center">
                                <q-btn @click="editPhase(phase.value, phase.label, phase.Start, phase.End)" flat dense icon="edit" color="primary" title="Edit this phase"></q-btn>
                                <q-btn @click="deletePhase(phase.value)" side flat dense icon="delete" color="negative" title="Delete this phase"></q-btn>
                            </td>
                        </tr>
                        <q-separator></q-separator>
                        </tbody>
                    </q-markup-table>
                    <q-dialog v-model="showAddPhase" persistent>
                        <add-phase :idProject="idProject" :codeProject="codeProject"></add-phase>
                    </q-dialog>
                    <q-dialog v-model="showEditPhase" persistent>
                        <edit-phase :idPhase="idPhase" :namePhase="namePhase" :startPhase="startPhase" :endPhase="endPhase"></edit-phase>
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
        getPhase: null,
        idProject: null,
        codeProject: null,
    },
  data () {
    return {
        showAddPhase: false,
        showEditPhase: false,
        phases: [],
        idPhase: null,
        namePhase: null, 
        startPhase: null, 
        endPhase: null
    }
  },
  created () {
    this.listPhases()
  },
  methods: {
    listPhases () {
      axios.get(this.$urlServer + 'phaseControllers/listPhase.php', {
        params: {
            projectId: this.idProject
        }
      }).then((dataFront) => {
        this.phases = dataFront.data
      })
    },
    enablePhase (id) {
        this.$q.dialog({
            title: 'Confirm Closing',
            message: 'Do you really want to enable this reporting phase ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'phaseControllers/changeStatusPhase.php', {
              params: {
                phaseId: id,
                status: 'Active'
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Reporting phase successfully enabled !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listPhases()
            })
        })
    },
    disablePhase (id) {
        this.$q.dialog({
            title: 'Confirm Closing',
            message: 'Do you really want to disable this user ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'phaseControllers/changeStatusPhase.php', {
              params: {
                phaseId: id,
                status: 'Closed'
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Reporting phase successfully disabled !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listPhases()
            })
        })
    },
    editPhase (id, name, start, end) {
      this.idPhase = id
      this.namePhase = name
      this.startPhase = start
      this.endPhase = end
      this.showEditPhase = true
    },
    deletePhase (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this reporting phase ? \n Not that user deletion includes deletion of all reports related',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'phaseControllers/deletePhase.php', {
              params: {
                phaseId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Reporting phase successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listPhases()
            })
        })
    }
  },

  components: {
    'add-phase': require('components/phase/AddPhase.vue').default,
    'edit-phase': require('components/phase/EditPhase.vue').default
  }
}
</script>
