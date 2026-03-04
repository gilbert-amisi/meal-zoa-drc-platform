<template>
    <q-card class="my-card" style="width: 100%; max-width: 900px;">
      <q-card-section>
        <div class="row bg-grey-1">
          <q-item-label class="text-h6"> Updating indicator assignment</q-item-label>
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
        <q-form class="flex flex-justify row items-start q-gutter-md">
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

                
            </div>
            <div style="width: 48%;">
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
                <div class="row q-mb-sm">
                    <q-editor v-model="instruction" ref="instruction" min-height="6.7rem" class="col" placeholder="Give instructions" />
                </div>
                <div align="right">
                    <q-btn icon="save" outline @click="addAssignment" label="Save Assignment" color="primary" type="submit" />   
                </div>
            </div>
        </q-form>
      </q-card-section>

    </q-card>
  </template>

  <script>
  const typeptions = ['Territory', 'Health zone']

  import axios from 'axios'

  export default {
    props: ['idAssignment', 'startAssign', 'endAssign', 'targetAssign', 'instructionAssign', 'nameIndicator', 'idProject'],
    data () {
      const addAssignment = () => {
        var frm = new FormData()
        frm.append('phaseId', this.phaseId)
        frm.append('assignIndicatorId', this.idAssignment)
        frm.append('performerId', this.performerId)
        frm.append('provinceId', this.provinceId)
        frm.append('areatype', this.areatype)
        frm.append('area', this.area)
        frm.append('start', this.start)
        frm.append('end', this.end)
        frm.append('target', this.targetexpected)
        frm.append('instruction', this.instruction)
        if (this.targetexpected !== null && this.performerId !== null && this.phaseId !== null && this.provinceId !== null && this.start !== null && this.end !== null) {
          axios.post(this.$urlServer + 'assignIndicatorControllers/updateAssignIndictaor.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: this.instruction,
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
        start: this.startAssign,
        end: this.endAssign,
        targetexpected: this.targetAssign,
        instruction: this.instructionAssign,
        phases: [],
        implementors: [],
        provinces: [],
        healthzones: [],
        territories: [],
        areas
      }
    },
    created () {
        this.listImplementors()
        this.listProvinces()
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
      }
    }
  }
</script>

<style lang="sass" scoped>
</style>
  