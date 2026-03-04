<template>
    <q-layout view="hHh Lpr lff" container style="height: 700px;" class="shadow-2 rounded-borders q-pa-sm">
      <q-header elevated class="bg-grey-3">
          <q-toolbar>
              <q-toolbar-title class="text-dark text-h6">Improving report of implementation</q-toolbar-title>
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
                        <div class="row q-mb-sm">
                          <q-input outlined aria-required="required" ref="date" mask="####-##-##" v-model="newdate" label="Implementation date" :rules="[ myRule ]" class="col">
                            <template v-slot:append>
                                <q-icon name="event" class="cursor-pointer">
                                <q-popup-proxy ref="qDateProxy">
                                    <q-date v-model="newdate" mask="YYYY-MM-DD"></q-date>
                                </q-popup-proxy>
                                </q-icon>
                            </template>
                          </q-input>
                        </div>
                        <div class="row q-mb-sm">
                          <q-input outlined :rules="[myRule]" v-model="newcost" type="number" ref="cost" label="Implementation cost" class="col" prefix="$">
                          </q-input>   
                        </div>
                        <div class="row q-mb-sm" v-if="fileName != null">
                            <q-file outlined :rules="[myRule]" method="POST" accept=".pdf, .doc, .docx, .png, .jpg, .jpeg, documents/*" @rejected="onRejected" 
                              v-model="newevidence" label="New file as evidence" class="col" name="evidence"
                            >
                            <template v-slot:append>
                              <q-icon name="attach_file" class="cursor-pointer"></q-icon>
                            </template>
                          </q-file>
                        </div>
                        <div class="row q-mb-sm" v-if="fileName == null">
                            <q-file outlined method="POST" accept=".pdf, .doc, .docx, .png, .jpg, .jpeg, documents/*" @rejected="onRejected" 
                              v-model="newevidence" label="New file as evidence" class="col" name="evidence"
                            >
                            <template v-slot:append>
                              <q-icon name="attach_file" class="cursor-pointer"></q-icon>
                            </template>
                          </q-file>
                        </div>
                        <div class="row q-mb-sm">
                          <q-editor v-model="newcomment" :rules="[myRule]" ref="comment" min-height="5rem" class="col" placeholder="Comment the report here" />
                        </div>
                        <div class="row q-mb-sm">
                          <q-editor v-model="newreference" :rules="[myRule]" ref="reference" min-height="5rem" class="col" placeholder="Reference people" />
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
  
  <script lang="js">
  import axios from 'axios'
  
  export default {
    props: ['reportId', 'date', 'cost', 'fileName', 'reference', 'comment'],
    data () {
      const addReport = () => {
        var frm = new FormData()
        frm.append('executionId', this.reportId)
        frm.append('date', this.newdate)
        frm.append('cost', this.newcost)
        frm.append('evidence', this.newevidence)
        frm.append('reference', this.newreference)
        frm.append('comment', this.newcomment)
        if (this.$refs.date.value != null && this.$refs.cost.value != null) {
          axios.post(this.$urlServer + 'executionControllers/updateExecution.php', frm, {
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
      return {
        addReport,
        newdate: this.date,
        newcost: this.cost,
        newreference: this.reference,
        newcomment: this.comment,
        newevidence: null
        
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
      }
    }
  }
  </script>
  
  <style lang="sass" scoped>
  </style>
  