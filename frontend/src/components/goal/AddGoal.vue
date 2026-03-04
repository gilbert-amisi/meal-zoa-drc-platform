<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label>Setting new specific objective in project {{ codeProject }}</q-item-label>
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
              label="Code of the specific goal"
              class="col"
            >
            </q-input>
          </div>
          <div class="row q-mb-sm">
            <q-editor v-model="name" ref="name" min-height="7rem" class="col" placeholder="Designation of the specific goal" />
          </div>
          <div align="right">
            <q-btn
              icon="save"
              outline
              @click="addGoal"
              label="Save goal"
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
    props: ['idProject', 'codeProject'],
    data () {
      const addGoal = () => {
        var frm = new FormData()
        frm.append('code', this.code)
        frm.append('name', this.name)
        frm.append('projectId', this.idProject)
        if (this.$refs.name.value !== null) {
          axios.post(this.$urlServer + 'specificGoalControllers/addSpecificGoal.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Specific goal successfully registered',
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            }).onOk(() => {
              this.$router.push('/goal')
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
        addGoal,
        code: null,
        name: null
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
  