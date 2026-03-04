<template>
    <q-card class="my-card">
      <q-card-section>
        <div class="row bg-grey-1">
          <q-item-label class="text-h6"> Assigning indicator to implementor</q-item-label>
          <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
        </div>
        
        <q-list flat bordered separator>
            <q-item>
                <q-item-section avatar>
                    <q-avatar style="width: 40px; height: 100%" :ratio="1" class="rounded-borders" square color="light-blue" text-color="white">KPI</q-avatar>
                </q-item-section>
                <q-item-section class="text-subtitle2">{{ nameIndicator }}</q-item-section>
            </q-item>
        </q-list>
      </q-card-section>
      <q-separator />
      <q-card-section>
        <q-form>
          <div class="flex flex-justify row items-start q-gutter-md">
            <div style="width: 48%;">
                <div class="row q-mb-sm">
                    <q-select :options="phases" outlined :rules="[myRule]" v-model="phaseId" 
                        label="Reporting Phase" class="col" emit-value ref="phaseId"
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
                    <q-input outlined :rules="[myRule]" v-model="targetexpected" type="number" ref="targetexpected" label="Expected target" class="col" 
                    >
                    </q-input>
                </div>

            </div>
          </div>
            
                
          <div class="row q-mb-sm">
              <q-editor v-model="instruction" ref="instruction" min-height="7rem" class="col" placeholder="Give instructions" />
          </div>
          <div align="right">
              <q-btn icon="save" outline @click="addAssignment" label="Save Assignment" color="primary" type="submit" />   
          </div>
        </q-form>
      </q-card-section>
      <q-separator />
      <q-card-section class="bg-grey-2">
            
        <q-markup-table flat bordered separator="cell">
            <thead class="bg-grey-1">
                <tr>
                    <th colspan="9">
                      <div class="text-h5 q-ml-md">List of assignments made for this indicator</div>
                    </th>
                </tr>
                <tr>
                    <th class="text-left">Phase</th>
                    <th class="text-left">Implementator</th>
                    <th class="text-left">Province</th>
                    <th class="text-left">Implementation Area</th>
                    <th class="text-left">Stat date</th>
                    <th class="text-left">End date</th>
                    <th class="text-left">Expected target</th>
                    <th class="text-left">Instruction</th>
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
                    <td class="text-left">{{ assignment.Target }}</td>
                    <td class="text-left">
                      <q-btn-dropdown flat dense no-caps label="Show instructions">
                        <q-list separator bordered>
                            <q-item clickable v-close-popup>
                            <q-item-section>
                                <q-item-label class="q-pa-md" v-html="assignment.Instruction"></q-item-label>
                            </q-item-section>
                            </q-item>
                        </q-list>
                      </q-btn-dropdown>
                    
                    </td>
                    
                    <td class="text-center">
                        <q-btn @click="updateAssignIndicator(assignment.value, assignment.Start, assignment.End, assignment.Target, assignment.Instruction)" flat dense icon="edit" color="primary" title="Edit this assignment"></q-btn>
                        <q-btn @click="deleteAssignment(assignment.value)" side flat dense icon="delete" color="negative" title="Delete this assignment"></q-btn>
                    </td>
                </tr>
                <q-separator></q-separator>
                </tbody>
                
        </q-markup-table>
        <q-dialog v-model="showEditAssign" persistent>
          <update-assignment :idAssignment="idAssignment" :startAssign="startAssign" :endAssign="endAssign" :targetAssign="targetAssign" :instructionAssign="instructionAssign" :nameIndicator="nameIndicator" :idProject="idProject"></update-assignment>
        </q-dialog>
    </q-card-section>
    </q-card>
  </template>

  <script>
  const typeptions = ['Territory', 'Health zone']

  import axios from 'axios'

  export default {
    props: ['idIndicator', 'nameIndicator', 'target', 'idProject'],
    data () {
      const addAssignment = () => {
        var frm = new FormData()
        frm.append('phaseId', this.phaseId)
        frm.append('indicatorId', this.idIndicator)
        frm.append('performerId', this.performerId)
        frm.append('provinceId', this.provinceId)
        frm.append('areatype', this.areatype)
        frm.append('area', this.area)
        frm.append('start', this.start)
        frm.append('end', this.end)
        frm.append('target', this.targetexpected)
        frm.append('instruction', this.instruction)
        if (Number(this.target) > this.$refs.targetexpected.value ) {
          axios.post(this.$urlServer + 'assignIndicatorControllers/addAssignIndicator.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Indicator successfully shared',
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
            message: 'Please check the value of expected target!',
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
        targetexpected: null,
        instruction: null,
        phases: [],
        implementors: [],
        provinces: [],
        healthzones: [],
        territories: [],
        assignments: [],
        areas,
        showEditAssign: false,
        idAssignment: null,
        startAssign: null,
        endAssign: null,
        targetAssign: null,
        instructionAssign: null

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
      listPhases () {
        axios.get(this.$urlServer + 'phaseControllers/listPhaseActive.php', {
          params: {
              projectId: this.idProject
          }
          }).then((dataFront) => {
              this.phases = dataFront.data
          })
      },
      listAssignments () {
        axios.get(this.$urlServer + 'assignIndicatorControllers/listAssignIndicator.php', {
          params: {
            indicatorId: this.idIndicator
          }
        }).then((dataFront) => {
            this.assignments = dataFront.data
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
      updateAssignIndicator (id, start, end, target, instruction) {
        this.idAssignment = id
        this.startAssign = start
        this.endAssign = end
        this.targetAssign = target
        this.instructionAssign = instruction
        this.showEditAssign = true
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
            axios.get(this.$urlServer + 'assignIndicatorControllers/deleteAssignIndicator.php', {
              params: {
                assignIndicatorId: id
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
      'update-assignment': require('components/indicator/UpdateAssignment.vue').default
    }
  }
</script>

<style lang="sass" scoped>
.my-card
  width: 100%
  max-width: 1300px,
</style>
  