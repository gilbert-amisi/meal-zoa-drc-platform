<template>
    <q-layout view="hHh Lpr lff" container style="height: 700px;" class="shadow-2 rounded-borders q-pa-sm">
      <q-header elevated class="bg-grey-3">
          <q-toolbar>
              <q-toolbar-title class="text-dark text-h6">Updating indicator achievement</q-toolbar-title>
              <q-space />
              <q-btn flat round dense icon="close" color="red" v-close-popup></q-btn>
          </q-toolbar>
      </q-header>
      <q-page-container>
          <q-page>
            <q-card class="my-card" flat bordered>
              <q-card-section horizontal>
                <q-card-section class="full-width" >
                  <q-list class="full-width" bordered separator>
                    <q-item clickable v-ripple>
                        <q-form class="full-width">
                            <div class="row q-mb-sm" v-if="typeIndicator!='Percentage'">
                                <q-input outlined :rules="[myRule]" v-model="newvalue" type="number" ref="value" label="Target achieved" class="col">
                                </q-input>   
                            </div>
                            <div class="row q-mb-sm" v-if="typeIndicator =='Percentage'">
                                <q-input prefix="%"  mask="##.##"
                                hint="Mask: ##.##" outlined :rules="[myRule]" v-model="newvalue" ref="value" label="Target achieved" class="col">
                                </q-input>   
                            </div>
                            <div class="row q-mb-sm">
                                <q-select :options="datasources" outlined :rules="[myRule]" v-model="newdatasource" ref="datasource" label="Sources of data"
                                use-input use-chips @new-value="createSource" multiple
                                class="col" emit-value 
                                >
                                </q-select>
                            </div>
                            <div class="row q-mb-sm" v-if="fileName != null">
                                <q-file :rules="[myRule]" outlined method="POST" accept=".pdf, .doc, .docx, .png, .jpg, .jpeg, documents/*" @rejected="onRejected" 
                                    v-model="newevidence" label="Attachement as evidence" class="col" name="evidence"
                                >
                                <template v-slot:append>
                                    <q-icon name="attach_file" class="cursor-pointer"></q-icon>
                                </template>
                                </q-file>
                            </div>
                            <div class="row q-mb-sm" v-if="fileName == null">
                                <q-file outlined method="POST" accept=".pdf, .doc, .docx, .png, .jpg, .jpeg, documents/*" @rejected="onRejected" 
                                    v-model="newevidence" label="Attachement as evidence" class="col" name="evidence"
                                >
                                <template v-slot:append>
                                    <q-icon name="attach_file" class="cursor-pointer"></q-icon>
                                </template>
                                </q-file>
                            </div>
                            <div class="row q-mb-sm">
                                <q-editor v-model="newcomment" :rules="[myRule]" ref="comment" min-height="7rem" class="col" placeholder="Comment the report here" />
                            </div>
                      
                            <div align="right">
                                <q-btn icon="send" outline @click="addReport" label="Submit report" color="primary" type="submit" />   
                            </div>
                        </q-form>
                    </q-item>  
                  </q-list>
                </q-card-section>
  
              </q-card-section>
            </q-card>
          </q-page>
      </q-page-container>
    </q-layout>
   
  </template>
  
  <script>
  import axios from 'axios'
  const sourcesOptions = ['Baseline', 'Midline', 'Endline', 'Routine activities']
  export default {
    props: ['reportId', 'value', 'fileName', 'datasource', 'comment', 'typeIndicator'],
    data () {
      const addReport = () => {
        var frm = new FormData()
        frm.append('fillId', this.reportId)
        frm.append('value', this.newvalue)
        frm.append('evidence', this.newevidence)
        frm.append('datasource', this.newdatasource)
        frm.append('comment', this.newcomment)
        if (this.$refs.value.value !== null) {
          axios.post(this.$urlServer + 'fillIndicatorControllers/updateFillIndicator.php', frm, {
            header: {
              'content-Type': 'multipart/form-data'
            }
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Report successfuly improved',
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
      const datasources = sourcesOptions
      return {
        addReport,
        newvalue: this.value,
        newdatasource: null,
        newcomment: this.comment,
        newevidence: null,
        datasources
        
      }
    },
    created () {
    },
    methods: {
      myRule (val) {
        return new Promise((resolve, reject) => {
          setTimeout(() => {
            resolve(!!val || '* Required')
          }, 500)
        })
      },
      createSource (val, done) {
        if (val.length > 0) {
            if (!sourcesOptions.includes(val)) {
                sourcesOptions.push(val)
            }
            done(val, 'toggle')
        }
     }
    }
  }
  </script>
  
  <style lang="sass" scoped>
  </style>
  