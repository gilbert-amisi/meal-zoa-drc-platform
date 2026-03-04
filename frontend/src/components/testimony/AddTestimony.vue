<template>
    <q-layout view="hHh Lpr lff" container style="height: 100%; max-width: 700px; width: 100%;" class="shadow-2 rounded-borders q-pa-sm">
      <q-header elevated class="bg-grey-3">
          <q-toolbar>
              <q-toolbar-title class="text-primary text-h6">Reporting testimonial</q-toolbar-title>
              <q-space />
              <q-btn flat round dense icon="close" color="red" v-close-popup></q-btn>
          </q-toolbar>
      </q-header>
      <q-page-container>
          <q-page>
            <q-card class="my-card" flat bordered>
              <q-card-section horizontal>
                <q-card-section class="full-width">
                  <q-list class="full-width" bordered separator>
  
                    <q-item clickable v-ripple>
                      <q-form class="full-width">
                        <q-item-label class="text-subtitle2">Project concerned</q-item-label>
                        <div class="row q-mb-sm">
                          <q-select :options="projects" outlined :rules="[myRule]" v-model="projectId"
                              label="Select the project" class="col" emit-value ref="projectId"
                          >
                          </q-select>
                        </div>
                        <q-item-label class="text-subtitle2">Type of Testimonial</q-item-label>
                        <div class="row q-mb-sm">
                          <q-select :options="types" outlined :rules="[myRule]" v-model="type" 
                              label="Type of Testimonial" class="col" emit-value ref="type"
                          >
                          </q-select>
                        </div>
                        <q-item-label class="text-subtitle2">Event location</q-item-label>
                        <div class="row q-mb-sm">
                    <q-select :options="provinces" outlined :rules="[myRule]" v-model="provinceId" 
                        label="Province" class="col" emit-value ref="provinceId"
                        @blur="listAreas(provinceId)"
                    >
                    </q-select>
                </div>
                <div class="row q-mb-sm">
                    <q-select :options="areas" outlined :rules="[myRule]" v-model="areatype" 
                        label="Area type" class="col" emit-value ref="areatype"
                    >
                    </q-select>
                </div>
                <div class="row q-mb-sm" v-if="areatype=='Territory'">
                    <q-select :options="territories" outlined :rules="[myRule]" v-model="area" 
                        label="Select Territory" class="col" emit-value ref="area" multiple
                    >
                    </q-select>
                </div>
                <div class="row q-mb-sm" v-if="areatype=='Health zone'">
                    <q-select :options="healthzones" outlined :rules="[myRule]" v-model="area" 
                        label="Select Health zone" class="col" emit-value ref="area" multiple use-chips
                    >
                    </q-select>
                </div>
                        <q-item-label class="text-subtitle2">Evidence (optional)</q-item-label>
                        <div class="row q-mb-sm">
                          <q-select :options="evidences" outlined v-model="typeevidence" 
                              label="Select type of file" class="col" emit-value ref="typeevidence"
                          >
                          </q-select>
                        </div>
                        <div class="row q-mb-sm" v-if="typeevidence=='Image'">
                            <q-file outlined method="POST" accept=".png, .jpg, .jpeg, .gif, images/*" @rejected="onRejected" 
                              v-model="evidence" label="Choose Image" class="col" name="evidence"
                            >
                            <template v-slot:append>
                              <q-icon name="attach_file" class="cursor-pointer"></q-icon>
                            </template>
                          </q-file>
                        </div>
                        <div class="row q-mb-sm" v-if="typeevidence=='Video'">
                            <q-file outlined method="POST" accept=".mov, .avi, .mp4, .flv, .wmv, .webm, .mkv, .svf, videos/*" @rejected="onRejected" 
                              v-model="evidence" label="Choose the video" class="col" name="evidence" max-total-size="512000000"
                            >
                            <template v-slot:append>
                              <q-icon name="attach_file" class="cursor-pointer"></q-icon>
                            </template>
                          </q-file>
                        </div>
                        <div class="row q-mb-sm" v-if="typeevidence=='Audio'">
                            <q-file outlined method="POST" accept=".mp3, .aac, .flac, .alac, Musiques/*" @rejected="onRejected" 
                              v-model="evidence" label="Choose the video" class="col" name="evidence" max-total-size="512000000"
                            >
                            <template v-slot:append>
                              <q-icon name="attach_file" class="cursor-pointer"></q-icon>
                            </template>
                          </q-file>
                        </div>
                        <div class="row q-mb-sm" v-if="typeevidence=='Document'">
                            <q-file outlined method="POST" accept=".pdf, .doc, .docx, .xls, .xlsx, documents/*" @rejected="onRejected" 
                              v-model="evidence" label="Choose the document" class="col" name="evidence"
                            >
                            <template v-slot:append>
                              <q-icon name="attach_file" class="cursor-pointer"></q-icon>
                            </template>
                          </q-file>
                        </div>
                        <div class="row q-mb-sm">
                          <q-editor v-model="comment" :rules="[myRule]" ref="comment" min-height="5rem" class="col" placeholder="Comment the report here" />
                        </div>
      
                        <div align="right">
                            <q-btn icon="send" outline @click="addTestimony" label="Submit testimonial" color="primary" type="submit" />   
                        </div>
                      </q-form>
                    </q-item>  
                  </q-list>
                </q-card-section>
  
                <q-separator vertical />
  
                
              </q-card-section>
            </q-card>
          </q-page>
      </q-page-container>
    </q-layout>
   
  </template>
  
  <script lang="js">
  import axios from 'axios'
  const evidenceoptions = ['Image', 'Video', 'Audio', 'Document']
  const areaptions = ['Territory', 'Health zone']
  const typeOptions = ['Complaint', 'Lesson Learned', 'Recommendation', 'Success History', 'Other']
  export default {
    data () {
      const addTestimony = () => {
        var frm = new FormData()
        frm.append('userId', this.userId)
        frm.append('projectId', this.projectId)
        frm.append('type', this.type)
        frm.append('provinceId', this.provinceId)
        frm.append('area', this.area)
        frm.append('typeevidence', this.typeevidence)
        frm.append('evidence', this.evidence)
        frm.append('comment', this.comment)
        if (this.$refs.projectId.value !== null && this.$refs.type.value !== null) {
          axios.post(this.$urlServer + 'testimonyControllers/addTestimony.php', frm, {
            header: {
              'content-Type': 'multipart/form-data'
            }
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Testimonial successfuly submitted',
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            }).onOk(() => {
              this.$router.push('/performing')
            })
          })
        } else {
          this.$q.dialog({
            title: 'Error',
            message: 'Data fill error!',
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
      const evidences = evidenceoptions
      const types = typeOptions
      const areas = areaptions
      return {
        addTestimony,
        date: null,
        type: null,
        projectId: null,
        provinceId: null,
        area: null, 
        areatype: null,
        typeevidence: null,
        comment: null,
        evidence: null,
        types,
        areas,
        evidences,
        projects: [],
        provinces: [],
        healthzones: [],
        territories: [],
        userId: this.$session.get(1),
        username: this.$session.get(2),
        typeUser: this.$session.get(3)
        
      }
    },
    created () {
      this.listprojects()
      this.listProvinces()
    },
    methods: {
      myRule (val) {
        return new Promise((resolve, reject) => {
          setTimeout(() => {
            resolve(!!val || '* Required')
          }, 500)
        })
      },
      listprojects () {
        axios.get(this.$urlServer + 'projectControllers/listProjectByPerformer.php', {
          params: {
            userId: this.userId
          }
        }).then((dataFront) => {
            this.projects = dataFront.data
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
  