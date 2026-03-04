<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div class="text-subtitle2">
          <q-item-label> KPI Updating : {{ nameIndicator }}</q-item-label>
        </div>
        <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
      </q-card-section>
      <q-separator />
      <q-card-section>
        <q-form>
          <div class="row q-mb-sm">
            <q-input outlined :rules="[myRule]" v-model="name"
              ref="name" label="Name of the indicator" class="col" 
            >
            </q-input>
          </div>
          <div class="row q-mb-sm">
            <q-select :options="objectives" outlined :rules="[myRule]" v-model="objective" ref="objective" label="Purpose of the indicator"
              use-input use-chips input-debounce="0"
              class="col" emit-value 
            >
            </q-select>
          </div>
          <div class="row q-mb-sm">
            <q-select :options="types" outlined :rules="[myRule]" v-model="type" ref="type" label="Type of variable"
              use-input use-chips input-debounce="0" @new-value="createType" @filter="filterFn"
              class="col" emit-value 
            >
            </q-select>
          </div>
          <div class="row q-mb-sm">
            <q-select :options="datasources" outlined :rules="[myRule]" v-model="datasource" ref="datasource" label="Sources of data"
              use-input use-chips input-debounce="0" @new-value="createSource" multiple
              class="col" emit-value 
            >
            </q-select>
          </div>
          <!-- <div class="row q-mb-sm">
            <q-input outlined :rules="[myRule]" v-model="target" type="number" 
              ref="target" label="Expected Target" class="col"  
            >
            </q-input>
          </div> -->
          <div class="row q-mb-sm" v-if="type!='Percentage'">
            <q-input outlined :rules="[myRule]" v-model="target" type="number" ref="target" label="Expected Target" class="col">
            </q-input>   
            </div>
            <div class="row q-mb-sm" v-if="type =='Percentage'">
            <q-input prefix="%"
                outlined :rules="[myRule]" v-model="target" ref="target" label="Expected Target" class="col">
            </q-input>   
            </div>
          <div class="row q-mb-sm">
            <q-editor v-model="comment" ref="comment" min-height="5rem" class="col" placeholder="Comment the indicator here" />
          </div>
              
          <div align="right">
            <q-btn icon="save" outline @click="editIndicator"
              label="Save changes" color="primary"  type="submit" 
            >
            </q-btn>
          </div>
        </q-form>
      </q-card-section>
    </q-card>
  </template>
  <script>
  
  import axios from 'axios'
  const typeOptions = ['Percentage', 'Number', 'Text',]
  const sourcesOptions = ['Baseline', 'Midline', 'Endline', 'Routine activities']
  const objectiveOptions = ['Reduce', 'Increase']
  export default {
    props: ['idIndicator', 'nameIndicator', 'targetIndicator', 'commentIndicator'],
    data () {
      const editIndicator = () => {
        var frm = new FormData()
        frm.append('indicatorId', this.idIndicator)
        frm.append('name', this.name)
        frm.append('type', this.type)
        frm.append('purpose', this.objective)
        frm.append('target', this.target)
        frm.append('comment', this.comment)
        frm.append('datasource', this.datasource)
        if (this.$refs.name.value !== null && this.$refs.type.value !== null && this.$refs.objective.value !== null && this.$refs.target.value) {
          axios.post(this.$urlServer + 'indicatorControllers/updateIndicator.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: this.target,
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            }).onOk(() => {
              this.$router.push('/indicator')
            })
          })
        } else {
          this.$q.dialog({
            title: 'Error',
            message: 'Fill all required fields please!',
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
      const types = typeOptions
      const datasources = sourcesOptions
      const objectives = objectiveOptions
      return {
        editIndicator,
        name: this.nameIndicator,
        type: null,
        objective: null,
        target: this.targetIndicator,
        comment: this.commentIndicator,
        datasource: null,
        types,
        datasources,
        objectives
      }
    },
    methods: {
      myRule (val) {
        return new Promise((resolve, reject) => {
          setTimeout(() => {
            resolve(!!val || '* Required')
          }, 500)
        })
      },
      createType (val, done) {
        if (val.length > 0) {
            if (!typeOptions.includes(val)) {
                typeOptions.push(val)
            }
            done(val, 'toggle')
        }
     },
     createSource (val, done) {
        if (val.length > 0) {
            if (!sourcesOptions.includes(val)) {
                sourcesOptions.push(val)
            }
            done(val, 'toggle')
        }
     },
     filterFn (val, update) {
      if (val === '') {
        update(() => {
          this.types = typeOptions
        })
        return
      }

      update(() => {
        const needle = val.toLowerCase()
        this.types = typeOptions.filter(v => v.toLowerCase().indexOf(needle) > -1)
      })
     }
    }
  }
  </script>
  <style lang="sass" scoped>
  .my-card
    width: 100%
    max-width: 700px
  </style>
  