<template>
    <q-page class="q-pa-sm">
        <q-layout view="hHh Lpr lff" container style="height: 800px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                <q-toolbar-title class="text-dark text-h6">PANEL OF PROJECTS IN PROGRAM {{ codeProgram }}</q-toolbar-title>
                <q-space />
                <q-btn v-if="typeUser=='Program Manager'" outline dense label="Add new project" icon="add" color="primary" @click="showAddProject = true"></q-btn>
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page padding>
                    <div class="items-start q-gutter-md" v-if="typeUser=='Program Manager'">

                        <q-card bordered v-for="project in projects" :key="project.value">
                              <q-item class="bg-grey-3">
                                <q-item-section>
                                  <q-item-label class="text-overline">PROJECT {{ project.label }}</q-item-label>
                                  <div class="text-h6 q-mt-sm q-mb-xs">{{ project.Title }}</div>
                                </q-item-section>

                                <q-item-section side>
                                  <div class="col-auto q-gutter-sm">
                                    <q-btn no-caps dense color="accent" icon="code" title="Define phases or cycle of reporting for this project" @click="routePhase(project.value, project.label)">Reporting Phases</q-btn>
                                    <q-btn no-caps dense color="primary" icon-right="bookmark" title="Set specific objectives and outcomes" @click="routeGoal(project.value, project.label)">Specific objectives</q-btn>
                                    <q-btn no-caps dense color="negative" icon-right="handshake" title="Show complaints, success histories and lessons learned" @click="routeTestimonial(project.value, project.label)">Testimonials</q-btn>
                                    
                                    
                                  </div>
                                </q-item-section>
                              </q-item>

                              <q-separator />

                              <q-card-section horizontal>
                                <q-card-section style="width: 95%;">
                                    <q-markup-table flat dense bordered separator="cell">
                                        <tbody>
                                            <tr>
                                                <td class="text-left">Goal (Global objective)</td>
                                                <td class="text-left" v-html="project.Goal"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-left" style="width: 20%;">Description</td>
                                                <td class="text-left" v-html="project.Description"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">Status</td>
                                                <td class="text-left row">
                                                    <b>{{ project.Status }}</b>
                                                    <q-space></q-space>
                                                    <q-spinner-dots size="2rem" color="red" v-if="project.Status=='Ongoing' || project.Status=='Active'" />
                                                </td>
                                                
                                            </tr>
                                            <tr>
                                                <td class="text-left">Sectors of intervention</td>
                                                <td class="text-left">{{ project.Sectors }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">Duration</td>
                                                <td class="text-left">
                                                    <div class="text-subtitle2">{{ (project.Duration/365).toFixed(1) }} years (From {{ project.Start }} To {{ project.End }})</div> 
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">Budget ($ or £)</td>
                                                <td class="text-left"><b>{{ project.Budget }}</b></td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">Project Manager</td>
                                                <td class="text-left"><b>{{ project.Name }}</b> ({{ project.Phone }})</td>
                                            </tr>
                                        </tbody>
                                    </q-markup-table>
                                </q-card-section>
                                
                                <q-separator vertical />
                                <q-card-actions vertical class="justify-around q-px-sm">
                                  <q-btn v-if="project.Status=='Ongoing' || project.Status=='Active'" flat dense color="red" icon="close" title="Close project" @click="closeProject(project.value)" />
                                  <q-btn v-if="project.Status=='Not launched' || project.Status=='Closed'" @click="launchProject(project.value)" flat dense color="accent" icon="refresh" title="Enable project" />
                                  <q-btn flat dense color="primary" icon="edit" title="Edit project" @click="editProject(project.value, project.label, project.Title , project.Goal, project.Start, project.End, project.Budget, project.Description)" />
                                  <q-btn flat dense color="negative" icon="delete" title="Delete project" @click="deleteProject(project.value)" />
                                </q-card-actions>

                              </q-card-section>
                        </q-card>
                    </div>

                    <div class="items-start q-gutter-md" v-if="typeUser=='Project Manager'">

                        <q-card bordered v-for="project in projects" :key="project.value" v-if="userId==project.userId">
                            <q-item class="bg-grey-3">
                                <q-item-section>
                                <q-item-label class="text-overline">PROJECT {{ project.label }}</q-item-label>
                                <div class="text-h6 q-mt-sm q-mb-xs">{{ project.Title }}</div>
                                </q-item-section>

                                <q-item-section side>
                                <div class="col-auto q-gutter-sm">
                                    <q-btn no-caps dense color="accent" icon="code" title="Define phases or cycle of reporting for this project" @click="routePhase(project.value, project.label)">Reporting Phases</q-btn>
                                    <q-btn no-caps dense color="primary" icon-right="bookmark" title="Set specific objectives and outcomes" @click="routeGoal(project.value, project.label)">Specific objectives</q-btn>
                                    <q-btn no-caps dense color="negative" icon-right="handshake" title="Show complaints, success histories and lessons learned" @click="routeTestimonial(project.value, project.label)">Testimonials</q-btn>
                                    
                                    
                                </div>
                                </q-item-section>
                            </q-item>

                            <q-separator />

                            <q-card-section horizontal>
                                <q-card-section style="width: 95%;">
                                    <q-markup-table flat dense bordered separator="cell">
                                        <tbody>
                                            <tr>
                                                <td class="text-left">Goal (Global objective)</td>
                                                <td class="text-left" v-html="project.Goal"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-left" style="width: 20%;">Description</td>
                                                <td class="text-left" v-html="project.Description"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">Status</td>
                                                <td class="text-left row">
                                                    <b>{{ project.Status }}</b>
                                                    <q-space></q-space>
                                                    <q-spinner-dots size="2rem" color="red" v-if="project.Status=='Ongoing' || project.Status=='Active'" />
                                                </td>
                                                
                                            </tr>
                                            <tr>
                                                <td class="text-left">Sectors of intervention</td>
                                                <td class="text-left">{{ project.Sectors }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">Duration</td>
                                                <td class="text-left">
                                                    <div class="text-subtitle2">{{ (project.Duration/365).toFixed(1) }} years (From {{ project.Start }} To {{ project.End }})</div> 
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">Budget</td>
                                                <td class="text-left"><b>{{ project.Budget }}</b> USD</td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">Project Manager</td>
                                                <td class="text-left"><b>{{ project.Name }}</b> ({{ project.Phone }})</td>
                                            </tr>
                                        </tbody>
                                    </q-markup-table>
                                </q-card-section>
                                
                                <q-separator vertical />
                                <q-card-actions vertical class="justify-around q-px-sm">
                                <q-btn v-if="project.Status=='Ongoing' || project.Status=='Active'" flat dense color="red" icon="close" title="Close project" @click="closeProject(project.value)" />
                                <q-btn v-if="project.Status=='Not launched' || project.Status=='Closed'" @click="launchProject(project.value)" flat dense color="accent" icon="refresh" title="Enable project" />
                                <q-btn flat dense color="primary" icon="edit" title="Edit project" @click="editProject(project.value, project.label, project.Title , project.Goal, project.Start, project.End, project.Budget, project.Description)" />
                                <q-btn flat dense color="negative" icon="delete" title="Delete project" @click="deleteProject(project.value)" />
                                </q-card-actions>

                            </q-card-section>
                        </q-card>
                    </div>
                    <q-dialog v-model="showAddProject" persistent>
                        <add-project :idProgram="idProgram" :codeProgram="codeProgram"></add-project>
                    </q-dialog>
                    <q-dialog v-model="showEditProject" persistent>
                        <edit-project :idProject="idProject" :codeProject="codeProject" :titleProject="titleProject" :goalProject="goalProject" :startProject="startProject" :endProject="endProject" :budgetProject="budgetProject" :descriptionProject="descriptionProject"></edit-project>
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
        getProject: null,
        idProgram: null,
        codeProgram: null,
    },
  data () {
    return {
        showAddProject: false,
        projects: [],
        showEditProject: false,
        idProject: null, 
        codeProject: null, 
        titleProject: null, 
        goalProject: null, 
        startProject: null,
        endProject: null,
        budgetProject: null, 
        descriptionProject: null,
        userId: this.$session.get(1),
        username: this.$session.get(2),
        typeUser: this.$session.get(3)
    }
  },
  created () {
    this.listprojects()
  },
  methods: {
    listprojects () {
      axios.get(this.$urlServer + 'projectControllers/listProject.php', {
        params: {
            idProgram: this.idProgram
        }
      }).then((dataFront) => {
        this.projects = dataFront.data
      })
    },
    routeGoal (val, code) {
        this.getProject(val, code)
        this.$router.push('/goal')
    },
    routeTestimonial (val, code) {
        this.getProject(val, code)
        this.$router.push('/testimony')
    },
    routePhase (val, code) {
        this.getProject(val, code)
        this.$router.push('/phase')
    },

    launchProject (id) {
        this.$q.dialog({
            title: 'Confirm Launching',
            message: 'Do you really want to launch this project ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'projectControllers/changeStatus.php', {
                params: {
                    projectId: id,
                    status: 'Ongoing'
                }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Project successfully launched !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listprojects()
            })
        })
    },
    closeProject (id) {
        this.$q.dialog({
            title: 'Confirm Closing',
            message: 'Do you really want to close this project ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'projectControllers/changeStatus.php', {
              params: {
                  projectId: id,
                  status: 'Closed'
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Project successfully closed !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listprojects()
            })
        })
    },
    editProject (idProject, codeProject, titleProject, goalProject, startProject, endProject, budgetProject, descriptionProject) {
        this.idProject = idProject, 
        this.codeProject = codeProject, 
        this.titleProject = titleProject, 
        this.goalProject = goalProject, 
        this.startProject = startProject, 
        this.endProject = endProject, 
        this.budgetProject = budgetProject, 
        this.descriptionProject = descriptionProject
        this.showEditProject = true
    },
    deleteProject (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this project ? \n Not that project deletion includes deletion of all data related',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'projectControllers/deleteProject.php', {
              params: {
                projectId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Project successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listprojects()
            })
        })
    }
  },

  components: {
    'add-project': require('components/project/AddProject.vue').default,
    'edit-project': require('components/project/EditProject.vue').default
  }
}
</script>
