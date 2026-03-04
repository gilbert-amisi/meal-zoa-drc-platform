<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div>
          <q-item-label class="text-h6"> {{ codeAct }} ASSIGNMENTS TO IMPLEMENTORS</q-item-label>
          <q-item-label class="text-subtitle2"> {{ nameAct }}</q-item-label>
        </div>
        <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
      </q-card-section>
      <q-separator />
      <q-card-section>
        <q-form>
          <div class="row items-start q-gutter-sm">
            <div style="width: 48%;">
                <div class="row q-mb-sm">
                    <q-select :options="phases" outlined :rules="[myRule]" v-model="phaseId" 
                        label="Phase of reporting" class="col" emit-value ref="phaseId"
                    >
                    </q-select>
                </div>
                <div class="row q-mb-sm">
                    <q-select :options="implementors" outlined :rules="[myRule]" v-model="performerId" 
                        label="Implementator" class="col" emit-value ref="performerId"
                    >
                    </q-select>
                </div>
                <div class="row q-mb-sm">
                    <q-select :options="provinces" outlined :rules="[myRule]" v-model="provinceId" 
                        label="Province of implementation" class="col" emit-value ref="provinceId"
                        @blur="listAreas(provinceId)"
                    >
                    </q-select>
                </div>
                <div class="row q-mb-sm">
                    <q-select :options="areas" outlined :rules="[myRule]" v-model="areatype" 
                        label="Type of implementation area" class="col" emit-value ref="areatype"
                    >
                    </q-select>
                </div>
                
            </div>
            <div style="width: 48%;">
              <div class="row q-mb-sm" v-if="areatype=='Territory'">
                    <q-select :options="territories" outlined :rules="[myRule]" v-model="area" 
                        label="Choose Territories" class="col" emit-value ref="area" multiple
                    >
                    </q-select>
                </div>
                <div class="row q-mb-sm" v-if="areatype=='Health zone'">
                    <q-select :options="healthzones" outlined :rules="[myRule]" v-model="area" 
                        label="Choose Health zones" class="col" emit-value ref="area" multiple use-chips
                    >
                    </q-select>
                </div>
                <div class="row q-mb-sm">
                    <q-input outlined aria-required="required" ref="start" mask="####-##-##" v-model="start" label="Start date" :rules="[ myRule ]" class="col">
                        <template v-slot:append>
                            <q-icon name="event" class="cursor-pointer">
                            <q-popup-proxy ref="qDateProxy">
                                <q-date v-model="start" mask="YYYY-MM-DD"></q-date>
                            </q-popup-proxy>
                            </q-icon>
                        </template>
                    </q-input>
                </div>

                <div class="row q-mb-sm">
                    <q-input outlined aria-required="required" ref="end" mask="####-##-##" v-model="end" label="End date" :rules="[ myRule ]" class="col">
                    <template v-slot:append>
                        <q-icon name="event" class="cursor-pointer">
                        <q-popup-proxy ref="qDateProxy">
                            <q-date v-model="end" mask="YYYY-MM-DD"></q-date>
                        </q-popup-proxy>
                        </q-icon>
                    </template>
                    </q-input>
                </div>
                
                <div class="row q-mb-sm">
                    <q-input outlined :rules="[myRule]" v-model="budget" type="number" ref="budget" label="Budget" class="col" prefix="$ or £"  
                    >
                    </q-input>
                </div>

                
            </div>
          </div>
            <div class="q-mb-sm">
              <q-editor v-model="instruction" ref="instruction" class="col" min-height="7rem" placeholder="Give instructions" />
            </div>
            <div align="right" class="q-mb-sm">
              <q-btn icon="save" outline @click="addAssignment" label="Save Assignment" color="primary" type="submit" />   
            </div>
        </q-form>
      </q-card-section>
      <q-separator />
      <q-card-section>
            
        <q-markup-table flat bordered separator="cell">
            <thead class="bg-grey-1">
              <tr>
                <th colspan="9">
                  <div class="text-h6">List of assigments made for this activity</div>
                </th>
              </tr>
                <tr>
                    <th class="text-left">Phase</th>
                    <th class="text-left">Implementator</th>
                    <th class="text-left">Province</th>
                    <th class="text-left">Implementation Area</th>
                    <th class="text-left">Stat date</th>
                    <th class="text-left">End date</th>
                    <th class="text-left">Budget</th>
                    <th class="text-center">Instruction</th>
                    <th class="text-center">Actions</th>
                    
                </tr>
            </thead>
            <tbody>
                <tr v-for="assignment in assignments" :key="assignment.value" :title="assignment.Instruction">
                    <td class="text-left">{{ assignment.Phase }}</td>
                    <td class="text-left">{{ assignment.Performer }}</td>
                    <td class="text-left">{{ assignment.Province }}</td>
                    <td class="text-left">{{ assignment.Area }} {{ assignment.Areatype }}</td>
                    <td class="text-left">{{ assignment.Start }}</td>
                    <td class="text-left">{{ assignment.End }}</td>
                    <td class="text-left">{{ assignment.Budget }}</td>
                    <td class="text-left">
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
                    
                    <td class="text-center">
                        <q-btn @click="editAssignment(assignment.value, assignment.Start, assignment.End, assignment.Budget, assignment.Instruction)" flat dense icon="edit" color="primary" title="Edit this assignment"></q-btn>
                        <q-btn @click="deleteAssignment(assignment.value)" side flat dense icon="delete" color="negative" title="Delete this assignment"></q-btn>
                    </td>
                </tr>
                <q-separator></q-separator>
                </tbody>
        </q-markup-table>
        <q-dialog v-model="showEditAssignment" persistent>
            <edit-assignment :idAssignment="idAssignment" :codeAct="codeAct" :nameAct="nameAct" :laststart="laststart" :lastend="lastend" :lastbudget="lastbudget" :lastinstruction="lastinstruction" :idProject="idProject"></edit-assignment>
        </q-dialog>
    </q-card-section>
    </q-card>
  </template>
  <script lang="js">
  const typeptions = ['Territory', 'Health zone']

  import axios from 'axios'

  export default {
    props: ['idAct', 'codeAct', 'nameAct', 'startAct', 'endAct', 'budgetAct', 'idProject'],
    data () {
      const addAssignment = () => {
        var frm = new FormData()
        frm.append('phaseId', this.phaseId)
        frm.append('activityId', this.idAct)
        frm.append('performerId', this.performerId)
        frm.append('provinceId', this.provinceId)
        frm.append('areatype', this.areatype)
        frm.append('area', this.area)
        frm.append('start', this.start)
        frm.append('end', this.end)
        frm.append('budget', this.budget)
        frm.append('instruction', this.instruction)
        if (this.$refs.start.value >= this.startAct && this.$refs.end.value <= this.$refs.endAct.value) {
          axios.post(this.$urlServer + 'assignmentControllers/addAssignment.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Activity Assignment successfully saved',
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            }).onOk(() => {
              this.listAssignments()
            })
          })
        } else {
          this.$q.dialog({
            title: 'Error',
            message: 'Please check dates and budget values!',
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
      const areas = typeptions
      return {
        addAssignment,
        phaseId: null,
        performerId: null,
        provinceId: null,
        areatype: null,
        area: null,
        start: null,
        end: null,
        budget: null,
        instruction: null,
        phases: [],
        implementors: [],
        provinces: [],
        healthzones: [],
        territories: [],
        assignments: [],
        areas,
        idAssignment: null,
        laststart: null,
        lastend: null,
        lastbudget: null,
        lastinstruction: null,
        showEditAssignment: false,

      }
    },
    created () {
        this.listImplementors()
        this.listProvinces()
        this.listAssignments()
        this.listPhases()
    },
    methods: {
      myRule (val) {
        return new Promise((resolve, reject) => {
          setTimeout(() => {
            resolve(!!val || '* Required')
          }, 500)
        })
      },
      listAssignments () {
        axios.get(this.$urlServer + 'assignmentControllers/listAssignment.php', {
          params: {
              activityId: this.idAct
            }
        }).then((dataFront) => {
            this.assignments = dataFront.data
        })
      },
      listPhases () {
        axios.get(this.$urlServer + 'phaseControllers/listPhaseActive.php', {
          params: {
              projectId: this.idProject
          }
          }).then((dataFront) => {
              this.phases = dataFront.data
          })
      },
      listImplementors () {
        axios.get(this.$urlServer + 'performerControllers/listPerformer.php', {
        }).then((dataFront) => {
            this.implementors = dataFront.data
        })
      },
      listProvinces () {
        axios.get(this.$urlServer + 'placeControllers/listProvince.php', {
        }).then((dataFront) => {
            this.provinces = dataFront.data
        })
      },
      listAreas (provinceId) {
        axios.get(this.$urlServer + 'placeControllers/listHealthZone.php', {
            params: {
                provinceId: provinceId
            }
        }).then((dataFront) => {
            this.healthzones = dataFront.data
        })
        axios.get(this.$urlServer + 'placeControllers/listTerritory.php', {
            params: {
                provinceId: provinceId
            }
        }).then((dataFront) => {
            this.territories = dataFront.data
        })
      },
      editAssignment (id, start, end, budget, instruction) {
        this.idAssignment = id
        this.laststart = start
        this.lastend = end
        this.lastbudget = budget
        this.lastinstruction = instruction
        this.showEditAssignment = true
      },
      deleteAssignment (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this assignment ? \n Not that assignment deletion includes deletion of all reports related',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'assignmentControllers/deleteAssignment.php', {
              params: {
                assignmentId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Assignment successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listAssignments()
            })
        })
      }
    },
    components: {
      'edit-assignment': require('components/activity/EditAssignment.vue').default
    }
  }
</script>

<style lang="sass" scoped>
.my-card
  width: 100%
  max-width: 1300px,
</style>
  