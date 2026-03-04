<template>
    <q-card class="my-card">
      <q-card-section class="row bg-grey-1">
        <div class="text-h6">
          <q-item-label> {{ codeResult }} : Setting Product</q-item-label>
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
              label="Product code"
              class="col"
              placeholder="eg. Product 1.1.1"
            >
            </q-input>
          </div>
          <div class="row q-mb-sm">
            <q-editor v-model="name" ref="name" min-height="7rem" class="col" placeholder="Product designation" />
          </div>
          <div align="right">
            <q-btn
              icon="save"
              outline
              @click="addProduct"
              label="Save product"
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
    props: ['idResult', 'codeResult'],
    data () {
      const addProduct = () => {
        var frm = new FormData()
        frm.append('code', this.code)
        frm.append('name', this.name)
        frm.append('resultId', this.idResult)
        if (this.$refs.name.value !== null) {
          axios.post(this.$urlServer + 'productControllers/addProduct.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Product successfully registered',
              ok: {
                push: true
              },
              cancel: {
                color: 'negative'
              },
              persistent: true
            }).onOk(() => {
              this.$router.push('/product')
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
        addProduct,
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
  