<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label> Updating Project {{ codeProject }}</q-item-label>
        </div>
        <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
      </q-card-section>
      <q-separator />
      <q-card-section>
        <q-form>
          <div class="flex flex-justify row items-start q-gutter-md">

            <div style="width: 48%;">
              <div class="row q-mb-sm">
                <q-input outlined
                  :rules="[myRule]"
                  v-model="code"
                  ref="code"
                  label="Code of the project"
                  class="col"
                >
                </q-input>
              </div>
              <div class="row q-mb-sm">
                <q-input outlined
                  :rules="[myRule]"
                  v-model="title"
                  ref="title"
                  label="Title of the project"
                  class="col"
                >
                </q-input>
              </div>

              <div class="row q-mb-sm">
                <q-select
                  :options="sectors" :rules="[myRule]"
                  outlined use-input use-chips 
                  input-debounce="0"
                  @new-value="createValue"
                  v-model="sector" multiple
                  ref="sector" class="col"
                  label="Intervention sectors"
                  emit-value
                >
                </q-select>
              </div>
              <div class="row q-mb-sm">
                <q-input outlined
                  :rules="[myRule]"
                  v-model="goal"
                  ref="goal"
                  label="Goal (Global objective)"
                  class="col"
                >
                </q-input>
              </div>

            </div>

            <div style="width: 48%;">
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
                <q-input outlined
                  :rules="[myRule]"
                  v-model="budget"
                  type="number"
                  ref="budget"
                  label="Budget"
                  class="col"
                  prefix="$"
                >
                </q-input>
              </div>
              <div class="row q-mb-sm">
                <q-select :options="managers" :rules="[myRule]" outlined
                  v-model="managerId" ref="managerId" class="col" 
                  label="Project Manager" emit-value 
                >
                </q-select>
              </div>

            </div>
          </div>
          <div class="row q-mb-sm">
            <q-editor v-model="description" ref="description" min-height="7rem" class="col" placeholder="Describe the program here" />
          </div>

          <div align="right">
            <q-btn icon="save" outline @click="editProject" 
              color="primary" type="submit" label="Save project" 
            >
            </q-btn>
          </div>
        </q-form>
      </q-card-section>
    </q-card>
  </template>

  <script>
  
  import axios from 'axios'

  const listSectors = [
  'Agricultural and value chain & market systems developement',
  'Environment and Wash',
  'Food safety and nutrition',
  'Gender',
  'Resilience and Economics',
  'Stabilisation and social cohesion'
]
  export default {
    props: ['idProject', 'codeProject', 'titleProject', 'goalProject', 'startProject', 'endProject', 'budgetProject', 'descriptionProject'],
    data () {
      const editProject = () => {
        var frm = new FormData()
        frm.append('projectId', this.idProject)
        frm.append('code', this.code)
        frm.append('title', this.title)
        frm.append('sector', this.sector)
        frm.append('goal', this.goal)
        frm.append('description', this.description)
        frm.append('start', this.start)
        frm.append('end', this.end)
        frm.append('budget', this.budget)
        frm.append('managerId', this.managerId)
        if (this.$refs.code.value !== null && this.title !== null && this.sector !== null && this.goal !== null && this.start !== null && this.end !== null && this.budget !== null && this.managerId !== null) {
          axios.post(this.$urlServer + 'projectControllers/updateProject.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Project successfully updated',
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            }).onOk(() => {
              window.location.reload()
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
      const sectors = listSectors
      return {
        editProject,
        code: this.codeProject,
        title: this.titleProject,
        goal: this.goalProject,
        description: this.descriptionProject,
        start: this.startProject,
        end: this.endProject,
        budget: this.budgetProject,
        sector: null,
        managerId: null,
        managers: [],
        sectors
      }
    },
    created () {
      this.listManagers()
    },
    methods: {
      myRule (val) {
        return new Promise((resolve, reject) => {
          setTimeout(() => {
            resolve(!!val || '* Required')
          }, 500)
        })
      },
      createValue (val, done) {
      if (val.length > 0) {
        if (!this.types.includes(val)) {
          this.types.push(val)
        }
        done(val, 'toggle')
      }
    },
    listManagers () {
      axios.get(this.$urlServer + 'projectManagerControllers/listProjectManager.php', {
      }).then((dataFront) => {
        this.managers = dataFront.data
      })
    }

    }
  }
</script>

<style lang="sass" scoped>
.my-card
  width: 100%
  max-width: 1200px,
</style>
  