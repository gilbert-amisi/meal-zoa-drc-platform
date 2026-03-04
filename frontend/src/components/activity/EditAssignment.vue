<template>
    <q-card class="my-card" style="width: 100%; max-width: 1000px;">
      <q-card-section class="row bg-grey-1">
        <div>
          <q-item-label class="text-h6">Updating assignment for {{ codeAct }}</q-item-label>
            <q-item-label caption> {{ nameAct }}</q-item-label>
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
                    <q-input outlined :rules="[myRule]" v-model="budget" type="number" ref="budget" label="Budget ($ or £)" class="col"  
                    >
                    </q-input>
                </div>

                
            </div>
          </div>
            <div class="q-mb-sm">
              <q-editor v-model="instruction" ref="instruction" class="col" min-height="7rem" placeholder="Give instructions" />
            </div>
            <div align="right" class="q-mb-sm">
              <q-btn icon="save" outline @click="editAssignment" label="Save changes" color="primary" type="submit" />   
            </div>
        </q-form>
      </q-card-section>
      <q-separator />
    </q-card>
  </template>

  <script>
  const typeptions = ['Territory', 'Health zone']

  import axios from 'axios'

  export default {
    props: ['idAssignment', 'codeAct', 'nameAct', 'laststart', 'lastend', 'lastbudget', 'lastinstruction', 'idProject'],
    data () {
      const editAssignment = () => {
        var frm = new FormData()
        frm.append('assignmentId', this.idAssignment)
        frm.append('phaseId', this.phaseId)
        frm.append('performerId', this.performerId)
        frm.append('provinceId', this.provinceId)
        frm.append('areatype', this.areatype)
        frm.append('area', this.area)
        frm.append('start', this.start)
        frm.append('end', this.end)
        frm.append('budget', this.budget)
        frm.append('instruction', this.instruction)
        if (this.phaseId !==null && this.performerId !==null && this.provinceId !==null && this.area !==null && this.budget !==null) {
          axios.post(this.$urlServer + 'assignmentControllers/updateAssignment.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Assignment successfully updated',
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
            message: 'Please fill all required fields!',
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
        editAssignment,
        phaseId: null,
        performerId: null,
        provinceId: null,
        areatype: null,
        area: null,
        start: this.laststart,
        end: this.lastend,
        budget: this.lastbudget,
        instruction: this.lastinstruction,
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
  