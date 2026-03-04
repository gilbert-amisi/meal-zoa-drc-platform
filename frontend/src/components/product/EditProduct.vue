<template>
    <q-card class="my-card">
      <q-card-section>
        <div class="row bg-grey-1">
          <q-item-label class="text-h6"> Updating product (Output)</q-item-label>
          <q-space></q-space>
        <q-btn flat round dense icon="close" v-close-popup></q-btn>
        </div>
        
        <q-list flat bordered separator>
            <q-item>
                <q-item-section avatar>
                    <q-btn color="light-blue" no-caps outline>{{codeProduct}}</q-btn>
                </q-item-section>
                <q-item-section class="text-subtitle2" v-html="nameProduct"></q-item-section>
            </q-item>
        </q-list>
      </q-card-section>
      <q-separator />
      <q-card-section>
        <q-form>
          <div class="row q-mb-sm">
            <q-input
              :rules="[myRule]"
              v-model="code"
              ref="code"
              label="Change code"
              class="col"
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
    props: ['idProduct', 'codeProduct', 'nameProduct'],
    data () {
      const addProduct = () => {
        var frm = new FormData()
        frm.append('code', this.code)
        frm.append('name', this.name)
        frm.append('productId', this.idProduct)
        if (this.$refs.code.value !== null && this.$refs.name.value !== null) {
          axios.post(this.$urlServer + 'productControllers/updateProduct.php', frm, {
          }).then((res) => {
            this.$q.dialog({
              title: 'Notification',
              message: 'Product successfully updated',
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
        code: this.codeProduct,
        name: this.nameProduct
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
  