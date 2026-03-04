<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label>Setting new program</q-item-label>
        </div>
        <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
      </q-card-section>
      <q-separator />
      <q-card-section>
        <q-form>
          <div class="row q-mb-sm">
            <q-input outlined
              :rules="[myRule]"
              v-model="code"
              ref="code"
              label="Code of the program"
              class="col"
            >
            </q-input>
          </div>
          <div class="row q-mb-sm">
            <q-input outlined
              :rules="[myRule]"
              v-model="title"
              ref="title"
              label="Title of the program"
              class="col"
            >
            </q-input>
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
              v-model="donor"
              ref="donor"
              label="Donors"
              class="col"
            >
            </q-input>
          </div>

          <div class="row q-mb-sm">
            <q-editor v-model="description" ref="description" min-height="5rem" class="col" placeholder="Describe the program here" />
          </div>

          <div align="right">
            <q-btn
              icon="save"
              outline
              @click="addProgram"
              label="Save program"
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
    data () {
      const addProgram = () => {
        var frm = new FormData()
        frm.append('code', this.code)
        frm.append('title', this.title)
        frm.append('description', this.description)
        frm.append('start', this.start)
        frm.append('end', this.end)
        frm.append('donor', this.donor)
        if (this.$refs.code.value !== null) {
          axios.post(this.$urlServer + 'programControllers/addProgram.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'program successfully registered',
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            }).onOk(() => {
              this.$router.push('/programing')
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
        addProgram,
        code: null,
        title: null,
        description: null,
        start: null,
        end: null,
        donor: null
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
  max-width: 800px,
</style>
  