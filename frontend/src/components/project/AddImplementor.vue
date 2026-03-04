<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label>SETTING PROJECTS IMPLEMENTORS</q-item-label>
        </div>
        <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
      </q-card-section>
      <q-separator />
      <q-card-section>
        <q-form>
            <div class="row q-mb-sm">
                <q-input outlined :rules="[myRule]" v-model="name" ref="name" label="Name" class="col" />
            </div>
            <div class="row q-mb-sm">
                <q-select :options="types" outlined :rules="[myRule]" v-model="type" 
                    label="Type" class="col" emit-value ref="type"
                >
                </q-select>
            </div>
            <div class="row q-mb-sm">
                <q-input outlined :rules="[myRule]" v-model="username" ref="username" label="Focal Point name" class="col" />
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
                <q-btn icon="save" outline @click="addImplementor" label="Save Project implementor" color="primary" type="submit" />   
            </div>
        </q-form>
      </q-card-section>

      <q-card-section>
        <q-markup-table flat bordered separator="cell">
            <thead class="bg-grey-1">
              <tr>
                <th colspan="7">
                  <div class="text-h6">List of Implementation Organisations</div>
                </th>
              </tr>
                <tr>
                    <th class="text-left">ID</th>
                    <th class="text-left">Name</th>
                    <th class="text-left">Type</th>
                    <th class="text-left">Responsable</th>
                    <th class="text-left">Email</th>
                    <th class="text-left">Phone</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
              <tr v-for="implementor in implementors" :key="implementor.value">
                  <td class="text-left">{{ implementor.value }}</td>
                  <td class="text-left">{{ implementor.label }}</td>
                  <td class="text-left">{{ implementor.Type }}</td>
                  <td class="text-left">{{ implementor.Username }}</td>
                  <td class="text-left">{{ implementor.Email }}</td>
                  <td class="text-left">{{ implementor.Phone }}</td>
                  
                  <td class="text-center">
                      <q-btn @click="editImplementor(implementor.value, implementor.label, implementor.UserId, implementor.Username, implementor.Type, implementor.Phone, implementor.Email)" flat dense icon="edit" color="primary" title="Edit this project implementor"></q-btn>
                      <q-btn @click="deleteImplementor(implementor.value)" side flat dense icon="delete" color="negative" title="Delete this project implementor"></q-btn>
                  </td>
              </tr>
              <q-separator></q-separator>
            </tbody>
        </q-markup-table>
        <q-dialog v-model="showEditImplementor" persistent>
          <edit-implementor :idPerformer="idPerformer" :namePerformer="namePerformer" :userIdPerformer="userIdPerformer" :usernamePerformer="usernamePerformer" 
                            :typePerformer="typePerformer" :phonePerformer="phonePerformer" :emailPerformer="emailPerformer">
          </edit-implementor>
        </q-dialog>

      </q-card-section>
    </q-card>
  </template>

  <script>
  
  import axios from 'axios'
  
  const typeOptions = ['Staff ZOA', 'Implementation Partner', 'Consortium Partner']

  export default {
    props: ['idProgram', 'codeProgram'],
    data () {
      const addImplementor = () => {
        var frm = new FormData()
        frm.append('name', this.name)
        frm.append('type', this.type)
        frm.append('username', this.username)
        frm.append('phone', this.phone)
        frm.append('email', this.email)
        if (this.$refs.name.value !== null) {
          axios.post(this.$urlServer + 'performerControllers/addPerformer.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Project implementor successfully added & its user account has been created',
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
      const types = typeOptions
      return {
        addImplementor,
        name: null,
        type: null,
        username: null,
        phone: null,
        email: null,
        types,
        implementors: [],
        idPerformer: null, 
        namePerformer: null,
        userIdPerformer: null,  
        usernamePerformer: null, 
        typePerformer: null, 
        phonePerformer: null, 
        emailPerformer: null,
        showEditImplementor: false
      }
    },
    created () {
        this.listImplementors()
    },
    methods: {
      myRule (val) {
        return new Promise((resolve, reject) => {
          setTimeout(() => {
            resolve(!!val || '* Required')
          }, 500)
        })
      },
      listImplementors () {
        axios.get(this.$urlServer + 'performerControllers/listPerformer.php', {
        }).then((dataFront) => {
            this.implementors = dataFront.data
        })
      },
      editImplementor (idPerformer, namePerformer, userIdPerformer, usernamePerformer, typePerformer, phonePerformer, emailPerformer) {
        this.idPerformer = idPerformer
        this.namePerformer = namePerformer
        this.userIdPerformer = userIdPerformer
        this.usernamePerformer = usernamePerformer
        this.typePerformer = typePerformer
        this.phonePerformer = phonePerformer
        this.emailPerformer = emailPerformer
        this.showEditImplementor = true
      },
      deleteImplementor (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this implementor ? \n Not that implementor deletion includes deletion of all its assignnments & reports',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'performerControllers/deletePerformer.php', {
              params: {
                performerId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Implementor successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listImplementors()
            })
        })
      }
    },
    components: {
    'edit-implementor': require('components/project/EditImplementor.vue').default
    }
  }
</script>

<style lang="sass" scoped>
.my-card
  width: 100%
  max-width: 1000px,
</style>
  