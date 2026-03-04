<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label>PROJECTS MANAGERS SETTINGS</q-item-label>
        </div>
        <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
      </q-card-section>
      <q-separator />
      <q-card-section>
          <div class="flex flex-justify row items-start q-gutter-md">

            <div style="width: 48%;">
                <q-form>
                    <div class="row q-mb-sm">
                        <q-input outlined :rules="[myRule]" v-model="name" ref="name" label="Name" class="col" />
                    </div>
                    <div class="row q-mb-sm">
                        <q-input type="email" outlined :rules="[myRule]" v-model="email" ref="email" label="E-mail"  class="col" >
                            <template v-slot:prepend>
                            <q-icon name="email" class="cursor-pointer"> </q-icon>
                            </template>
                        </q-input>
                    </div>
                    <div class="row q-mb-sm">
                        <q-input type="tel" outlined :rules="[myRule]" v-model="phone" ref="phone" label="Phone number" mask="+### ### ### ###" class="col">
                            <template v-slot:prepend>
                            <q-icon name="phone" class="cursor-pointer"> </q-icon>
                            </template>
                        </q-input>
                    </div>
        
                    <div align="right">
                        <q-btn icon="save" outline @click="addManager" label="Save Project manager" color="primary" type="submit" />   
                    </div>
                </q-form>

            </div>

            <div style="width: 48%;">
                <q-markup-table flat bordered separator="cell">
                    <thead class="bg-grey-1">
                        <tr>
                            <th class="text-left">ID</th>
                            <th class="text-left">Name</th>
                            <th class="text-left">Email</th>
                            <th class="text-left">Phone</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="manager in managers" :key="manager.value">
                            <td class="text-left">{{ manager.value }}</td>
                            <td class="text-left">{{ manager.label }}</td>
                            <td class="text-left">{{ manager.Email }}</td>
                            <td class="text-left">{{ manager.Phone }}</td>
                            
                            <td class="text-center">
                                <q-btn flat dense icon="edit" color="primary" title="Edit this project manager"></q-btn>
                                <q-btn side flat dense icon="delete" color="negative" title="Delete this project manager"></q-btn>
                            </td>
                        </tr>
                        <q-separator></q-separator>
                        </tbody>
                    </q-markup-table>
              
            </div>
          </div>
      </q-card-section>
    </q-card>
  </template>
  <script lang="js">
  
  import axios from 'axios'

  export default {
    props: ['idProgram', 'codeProgram'],
    data () {
      const addManager = () => {
        var frm = new FormData()
        frm.append('name', this.name)
        frm.append('phone', this.phone)
        frm.append('email', this.email)
        if (this.$refs.name.value !== null) {
          axios.post(this.$urlServer + 'projectManagerControllers/addProjectManager.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Project Manager successfully added & its user account has been created',
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            }).onOk(() => {
              this.$router.push('/user')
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
        addManager,
        name: null,
        phone: null,
        email: null,
        managers: [] 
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
  max-width: 1300px,
</style>
  