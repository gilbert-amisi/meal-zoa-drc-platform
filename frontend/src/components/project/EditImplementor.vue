<template>
    <q-card class="my-card" style="width: 100%; max-width: 700px;">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label>Updating Implementor {{ userIdPerformer }}</q-item-label>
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
    </q-card>
  </template>

  <script>
  
  import axios from 'axios'
  
  const typeOptions = ['Staff ZOA', 'Implementation Partner', 'Consortium Partner']

  export default {
    props: ['idPerformer', 'namePerformer', 'userIdPerformer', 'usernamePerformer', 'typePerformer', 'phonePerformer', 'emailPerformer'],
    data () {
      const addImplementor = () => {
        var frm = new FormData()
        frm.append('name', this.name)
        frm.append('type', this.type)
        frm.append('username', this.username)
        frm.append('phone', this.phone)
        frm.append('email', this.email)
        frm.append('performerId', this.idPerformer)
        frm.append('userId', this.userIdPerformer)
        if (this.$refs.name.value !== null && this.type !== null && this.username !== null && this.phone !== null && this.email !== null) {
          axios.post(this.$urlServer + 'performerControllers/updatePerformer.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Project implementor & its user account successfully updated',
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
        name: this.namePerformer,
        type: this.typePerformer,
        username: this.usernamePerformer,
        phone: this.phonePerformer,
        email: this.emailPerformer,
        types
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
            })
        })
    }
    }
  }
</script>

<style lang="sass" scoped>
</style>
  