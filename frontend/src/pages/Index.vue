<template>
  <q-page class="flex flex-center">
    <q-card flat bordered style="max-width: 600px; width: 100%;">
            <q-card-section class="row bg-grey-2">
              <img class="col"
                alt="ZOA logo"
                src="~assets/logo.svg"
                style="width: 100px; height: 100px"
              >
            </q-card-section><hr>
            <q-card-section horizontal class="flex-center q-pa-md">
              <q-form class="full-width">
                <div class="row q-mb-sm">
                  <q-input v-model="email" ref="email" label="E-mail" class="col" :rules="[ myRule ]" clearable outlined>
                    <template v-slot:prepend>
                      <q-icon name="email" class="cursor-pointer"></q-icon>
                    </template>
                  </q-input>
                </div>
                <div class="row q-mb-sm">
                  <q-input v-model="password" label="Password" ref="password" class="col" :rules="[ myRule ]" outlined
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
                <div align="center" class="q-mb-sm">
                  <q-btn @click="loginUser" icon="login" size="14px"
                    label="Login" color="red-8" type="submit" rounded outline dense no-caps no-wrap class="col q-px-xl q-py-xs">
                  </q-btn>
                </div>
              </q-form>
            </q-card-section><hr>
            <div class="full-width text-center q-pa-md bg-grey-2">
                  <div class="text-subtitle1">For ZOA Intervention Quality Assurance in DRC</div>
                  <div class="text-subtitle2">
                    <a href="https://dmlcongo.com" exact>Designed by DML Congo</a>
                  </div>
                </div>
          </q-card>
  </q-page>
</template>
<script>
import axios from 'axios'
import vue from 'vue'
import mysession from 'vue-session'
vue.use(mysession)
export default {
  name: 'PageIndex',
  data () {
    return {
      email: '',
      password: '',
      isPwd: true
    }
  },
  methods: {
    myRule (val) {
      return new Promise((resolve, reject) => {
        setTimeout(() => {
          resolve(!!val || '* Required')
        }, 1000)
      })
    },
    loginUser () {
      axios.get(this.$urlServer + 'loginControllers/login.php', {
        params: {
          email: this.$refs.email.value,
          password: this.$refs.password.value
        }
      }).then((res) => {
        this.$session.set(1, res.data[0].idUser)
        this.$session.set(2, res.data[0].nomUser)
        this.$session.set(3, res.data[0].catUser)
        this.$session.set(4, res.data[0].email)
        this.$session.set(5, res.data[0].telephone)
        this.$session.set(6, res.data[0].photoPro)
        window.location.reload()
      })
    }
  }
}
</script>
