<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label>Updating reporting phase {{ idPhase }}</q-item-label>
        </div>
        <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
      </q-card-section>
      <q-separator />
      <q-card-section>
        <q-form>
          <div class="row q-mb-sm">
            <q-select
            :options="designations"
            outlined
            :rules="[myRule]"
            use-input
            use-chips
            input-debounce="0"
            @new-value="createValue"
            @filter="filterFn"
            v-model="name"
            ref="name"
            label="Phase designation"
            class="col"
            emit-value
          ></q-select>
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
          <div align="right">
            <q-btn
              icon="save"
              outline
              @click="updatePhase"
              label="Save phase"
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
  const optionPhases = [
  'Phase 1',
  'Phase 2',
  'Phase 3',
  'Phase 4'
]
  export default {
    props: ['idPhase', 'namePhase', 'startPhase', 'endPhase'],
    data () {
      const updatePhase = () => {
        var frm = new FormData()
        frm.append('name', this.name)
        frm.append('start', this.start)
        frm.append('end', this.end)
        frm.append('phaseId', this.idPhase)
        if (this.$refs.name.value !== null && this.start !== null && this.end !== null) {
          axios.post(this.$urlServer + 'phaseControllers/updatePhase.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Reporting phase successfully update' + this.name,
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
      const designations = optionPhases
      return {
        updatePhase,
        name: this.namePhase,
        start: this.startPhase,
        end: this.endPhase,
        designations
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
      createValue (val, done) {
        if (val.length > 0) {
          if (!optionPhases.includes(val)) {
            optionPhases.push(val)
          }
          done(val, 'toggle')
        }
      },
      filterFn (val, update) {
        if (val === '') {
          update(() => {
            this.designations = optionPhases
          })
          return
      }

      update(() => {
        const needle = val.toLowerCase()
        this.designations = optionPhases.filter(v => v.toLowerCase().indexOf(needle) > -1)
      })
      }
    }
  }
  </script>
  <style lang="sass" scoped>
  .my-card
    width: 100%
  </style>
  