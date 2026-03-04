<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label> {{ codeGoal }} : Setting Result</q-item-label>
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
              label="Code of result"
              class="col"
            >
            </q-input>
          </div>
          <div class="row q-mb-sm">
            <q-editor v-model="name" ref="name" min-height="7rem" class="col" placeholder="Designation of the result" />
          </div>
          <div align="right">
            <q-btn
              icon="save"
              outline
              @click="addResult"
              label="Save result"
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
    props: ['idGoal', 'codeGoal'],
    data () {
      const addResult = () => {
        var frm = new FormData()
        frm.append('code', this.code)
        frm.append('name', this.name)
        frm.append('specificGoalId', this.idGoal)
        if (this.$refs.name.value !== null) {
          axios.post(this.$urlServer + 'resultControllers/addResult.php', frm, {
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
      return {
        addResult,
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
  