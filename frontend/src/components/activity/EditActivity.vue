<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label> {{ codeAct }}  updating</q-item-label>
        </div>
        <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
      </q-card-section>
      <q-separator />
      <q-card-section>
        <q-form>
          <div class="row q-mb-sm">
            <q-input
              outlined
              :rules="[myRule]"
              v-model="code"
              ref="code"
              label="Code of activity"
              class="col"
            >
            </q-input>
          </div>
          <div class="row q-mb-sm">
            <q-editor v-model="name" ref="name" min-height="5rem" class="col" placeholder="Designation of the activity" />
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
          <div align="right">
            <q-btn
              icon="save"
              outline
              @click="editActivity"
              label="Save Activity"
              color="primary"
              type="submit"
            >
            </q-btn>
          </div>
        </q-form>
      </q-card-section>
    </q-card>
  </template>

  <script>
  
  import axios from 'axios'
  export default {
    props: ['idAct', 'codeAct', 'nameAct', 'startAct', 'endAct', 'budgetAct'],
    data () {
      const editActivity = () => {
        var frm = new FormData()
        frm.append('activityId', this.idAct)
        frm.append('code', this.code)
        frm.append('name', this.name)
        frm.append('start', this.start)
        frm.append('end', this.end)
        frm.append('budget', this.budget)
        if (this.$refs.name.value !== null && this.$refs.name.value !== null && this.$refs.budget.value !== null && this.$refs.start.value <= this.$refs.end.value) {
          axios.post(this.$urlServer + 'activityControllers/updateActivity.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Activity successfully updated',
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            }).onOk(() => {
              this.$router.push('/activity')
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
      return {
        editActivity,
        code: this.codeAct,
        name: this.nameAct,
        start: this.startAct,
        end: this.endAct,
        budget: this.budgetAct
      }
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
  .my-card
    width: 100%
  </style>
  