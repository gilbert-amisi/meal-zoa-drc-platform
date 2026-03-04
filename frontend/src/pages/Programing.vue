<template>
    <q-page class="q-pa-sm">
        <q-layout view="hHh Lpr lff" container style="height: 800px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                <q-toolbar-title class="text-dark text-h6">PANEL OF PROGRAMS IN DRC</q-toolbar-title>
                <q-space />
                <q-btn v-if="typeUser=='Program Manager'" outline dense label="Add new program" icon="add" color="primary" @click="showAddProgram = true"></q-btn>
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page padding>
                    <div class="flex flex-justify row items-start q-gutter-md">
                        <q-card bordered style="width: 48%; height: 350px; overflow: scroll;" v-for="program in programs" :key="program.value">
                            <q-item class="bg-grey-2">
                                <q-item-section>
                                  <q-item-label class="text-overline">PROGRAM {{ program.label }}</q-item-label>
                                  <div class="text-h6 q-mt-sm q-mb-xs">{{ program.Title }}</div>
                                </q-item-section>

                                <q-item-section side>
                                  <div class="col-auto q-gutter-sm">
                                    <q-btn no-caps dense color="accent" icon="archive" @click="listProjects(program.value, program.label)">Panel of Projects</q-btn>
                                    <q-btn color="grey-7" round flat icon="more_vert" v-if="typeUser=='Program Manager'">
                                        <q-menu cover auto-close>
                                            <q-list separator>
                                                <q-item clickable v-ripple @click="editProgram (program.value, program.label, program.Title, program.Start, program.End, program.Description, program.Donor)">
                                                    <q-item-section side><q-icon name="edit" color="primary"></q-icon></q-item-section>
                                                    <q-item-section>Edit program</q-item-section>
                                                    
                                                </q-item>
                                                <q-item clickable v-ripple @click="deleteProgram(program.value)">
                                                    <q-item-section side><q-icon name="delete" color="negative"></q-icon></q-item-section>
                                                    <q-item-section>Delete program</q-item-section>
                                                </q-item>
                                                <q-item clickable v-if="program.Status=='Ongoing' || program.Status=='Active'" @click="closeProgram(program.value)">
                                                    <q-item-section side><q-icon name="close" color="red"></q-icon></q-item-section>
                                                    <q-item-section>Close program </q-item-section>
                                                </q-item>
                                                <q-item clickable v-if="program.Status=='Closed'" @click="launchProgram(program.value)">
                                                    <q-item-section side><q-icon name="refresh" color="accent"></q-icon></q-item-section>
                                                    <q-item-section>Launch program </q-item-section>
                                                </q-item>
                                            </q-list>
                                        </q-menu>
                                    </q-btn>
                                  </div>
                                </q-item-section>

                              </q-item>

                            <q-separator />
                            <q-card-section>
                                <q-markup-table flat bordered separator="cell">
                                    <tbody class="bg-white">
                                        <tr>
                                            <td class="text-left" style="width: 20%;">Descriprion</td>
                                            <td class="text-left" v-html="program.Description"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-left">Status</td>
                                            <td class="text-left row">
                                                <b>{{ program.Status }}</b>
                                                <q-space></q-space>
                                                <q-spinner-dots size="1.5rem" color="red" v-if="program.Status=='Active' || program.Status=='Ongoing'" />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-left">Duration</td>
                                            <td class="text-left row"><b>{{ (program.Duration/365).toFixed(1) }} years</b>
                                                <q-space/>
                                                From {{ program.Start }} To {{ program.End }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-left">Donors</td>
                                            <td class="text-left">{{ program.Donor }}</td>
                                        </tr>
                                    </tbody>
                                    </q-markup-table>
                                </q-card-section>

                        </q-card>
                    </div>
                    <q-dialog v-model="showAddProgram" persistent>
                        <add-program></add-program>
                    </q-dialog>
                    <q-dialog v-model="showEditProgram" persistent>
                        <edit-program :idProgram="idProgram" :codeProgram="codeProgram" :titleProgram="titleProgram" :startProgram="startProgram" :endProgram="endProgram" :descriptionProgram="descriptionProgram" :donorProgram="donorProgram"></edit-program>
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
        getProgram: null
    },
  data () {
    return {
        showAddProgram: false,
        programs: [],
        showEditProgram: false,
        idProgram: null, 
        codeProgram: null, 
        titleProgram: null, 
        startProgram: null,
        endProgram: null,
        descriptionProgram: null,
        donorProgram: null,
        userId: this.$session.get(1),
        username: this.$session.get(2),
        typeUser: this.$session.get(3)
        
    }
  },
  created () {
    this.listPrograms()
  },
  methods: {
    listPrograms () {
      axios.get(this.$urlServer + 'programControllers/listProgram.php', {
      }).then((dataFront) => {
        this.programs = dataFront.data
      })
    },
    listProjects (val, code) {
        this.getProgram(val, code)
        this.$router.push('/project')
    },
    launchProgram (id) {
        this.$q.dialog({
            title: 'Confirm Launching',
            message: 'Do you really want to launch this program ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'programControllers/changeStatus.php', {
                params: {
                    programId: id,
                    status: 'Ongoing'
                }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Program successfully launched !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listPrograms()
            })
        })
    },
    closeProgram (id) {
        this.$q.dialog({
            title: 'Confirm Closing',
            message: 'Do you really want to close this program ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'programControllers/changeStatus.php', {
                params: {
                    programId: id,
                    status: 'Closed'
                }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Program successfully closed !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listPrograms()
            })
        })
    },
    editProgram (idProgram, codeProgram, titleProgram, startProgram, endProgram, descriptionProgram, donorProgram) {
        this.idProgram = idProgram, 
        this.codeProgram = codeProgram, 
        this.titleProgram = titleProgram, 
        this.startProgram = startProgram, 
        this.endProgram = endProgram, 
        this.descriptionProgram = descriptionProgram
        this.donorProgram = donorProgram,
        this.showEditProgram = true
    },
    deleteProgram (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this program ? \n Not that program deletion includes deletion of all its projects',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'programControllers/deleteProgram.php', {
                params: {
                    programId: id
                }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Program successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listPrograms()
            })
        })
    }
    

  },

  components: {
    'add-program': require('components/program/AddProgram.vue').default,
    'edit-program': require('components/program/EditProgram.vue').default
  }
}
</script>
