<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label>Edit Your Profile</q-item-label>
        </div>
        <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
      </q-card-section>
      <q-separator />
      <q-card-section avatar class="relative-center">
        <div class="relative-center text-center">
            <q-avatar size="150px">
            <q-img
                :src="photo"
                style="max-width: 150px; height: 150px;"
                fit="Current photo"
            >
                <div class="absolute-bottom text-subtitle2 text-center">
                    Current photo
                </div>
            </q-img>
        </q-avatar>
        </div>
        
      </q-card-section>
      <q-card-section>
        
        <q-form>
          <div class="row q-mb-sm">
            <q-input
              :rules="[myRule]"
              v-model="newname"
              ref="name"
              label="Username"
              class="col"
            >
            <template v-slot:prepend>
                <q-icon name="account_circle" class="cursor-pointer"> </q-icon>
              </template>
            </q-input>
          </div>
          <div class="row q-mb-sm">
            <q-input
              type="email"
              :rules="[myRule]"
              v-model="newemail"
              ref="email"
              label="E-mail"
              class="col"
            >
              <template v-slot:prepend>
                <q-icon name="email" class="cursor-pointer"> </q-icon>
              </template>
            </q-input>
          </div>
          <div class="row q-mb-sm">
            <q-input
              type="tel"
              :rules="[myRule]"
              v-model="newphone"
              ref="phone"
              label="Phone number"
              mask="+### ### ### ###"
              class="col"
            >
              <template v-slot:prepend>
                <q-icon name="phone" class="cursor-pointer"> </q-icon>
              </template>
            </q-input>
          </div>
          <div class="row q-mb-sm">
                <q-input v-model="newpassword" label="New Password" ref="password" class="col"
                :type="isPwd ? 'password' : 'text'">
                <template v-slot:prepend>
                    <q-icon name="lock" class="cursor-pointer"></q-icon>
                </template>
                <template v-slot:append>
                <q-icon :name="isPwd ? 'visibility_off' : 'visibility'"
                    class="cursor-pointer" @click="isPwd = !isPwd"
                />
                </template>
                </q-input>
            </div>
          <div class="row q-mb-sm">
            <q-file method="POST" accept=".png, .jpg, .jpeg, .gif, images/*" @rejected="onRejected" 
                v-model="newphoto" label="New profile photo" class="col" name="newphoto"
            >
            <template v-slot:prepend>
                <q-icon name="image" class="cursor-pointer"></q-icon>
            </template>
            </q-file>
        </div>

          <div align="right">
            <q-btn
              icon="save"
              outline
              @click="saveProfile"
              label="Save changes"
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
    props: ['userId', 'username', 'email', 'phone', 'photo'],
    data () {
      const saveProfile = () => {
        var frm = new FormData()
        frm.append('userId', this.userId)
        frm.append('username', this.newname)
        frm.append('email', this.newemail)
        frm.append('phone', this.newphone)
        frm.append('password', this.newpassword)
        frm.append('photo', this.newphoto)
        if (this.$refs.name.value !== null && this.$refs.email.value !== null && this.$refs.phone.value !== null) {
          axios.post(this.$urlServer + 'userControllers/updateUser.php', frm, {
            header: {
              'content-Type': 'multipart/form-data'
            }
          }).then(() => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Your profile has successfully been updated',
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
        saveProfile,
        newname: this.username,
        newemail: this.email,
        newphone: this.phone,
        newpassword: '',
        newphoto: '',
        isPwd: true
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
    max-width: 600px,
  </style>
  