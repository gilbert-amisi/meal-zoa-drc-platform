<template>
    <q-page class="q-pa-sm">
        <q-layout view="hHh Lpr lff" container style="height: 700px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                <q-toolbar-title class="text-dark">{{ this.codeResult }}: PANEL OF PROUDUCTS (OUTPUTS)</q-toolbar-title>
                <q-space />
                <q-btn outline dense label="Add new Product" icon="add" color="primary" @click="showAddProduct = true"></q-btn>
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page padding>
                    <q-markup-table flat bordered separator="cell">
                        <thead class="bg-grey-1">
                            <tr>
                                <th class="text-left">Code & Designation</th>
                                <th class="text-center">Indicators panel</th>
                                <th class="text-center">Activities timeline</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr v-for="product in products" :key="product.value">
                            <td class="text-left row">
                                <div side>{{ product.label }} ~</div>
                                <div v-html="product.Name"></div>
                            </td>

                            <td class="text-center">
                                <q-btn title="Show indicators of this output" dense text-color="accent" icon="flag" @click="routeIndicator(product.value, product.label, 'Product')" label="List of indicators">
                                </q-btn>
                            </td>
                            <td class="text-center">
                                <q-btn dense color="white" text-color="teal" @click="routeActivity(product.value, product.label, 'Product')" icon="widgets" label="Timeline of activities">
                                </q-btn>
                            </td>
                            <td class="text-center">
                                <q-btn @click="editProduct(product.value, product.label, product.Name)" flat dense icon="edit" color="primary" title="Edit this product"></q-btn>
                                <q-btn @click="deleteProduct(product.value)" side flat dense icon="delete" color="negative" title="Delete this product"></q-btn>
                            </td>
                        </tr>
                        <q-separator></q-separator>
                        </tbody>
                    </q-markup-table>
                    <q-dialog v-model="showAddProduct" persistent>
                        <add-product :idResult="idResult" :codeResult="codeResult"></add-product>
                    </q-dialog>
                    <q-dialog v-model="showEditProduct" persistent>
                        <edit-product :idProduct="idProduct" :codeProduct="codeProduct" :nameProduct="nameProduct"></edit-product>
                    </q-dialog>
                </q-page>
            </q-page-container>
        </q-layout>
    </q-page>
</template>

<script>
import vue from 'vue'
import axios from 'axios'
import mysession from 'vue-session'
vue.use(mysession)
export default {
    props: {
        getProduct: null,
        idResult: null,
        codeResult: null
    },
  data () {
    return {
        showAddProduct: false,
        showEditProduct: false,
        products: [],
        idProduct: null,
        codeProduct: null,
        nameProduct: null
    }
  },
  created () {
    this.listProducts()
  },
  methods: {
    listProducts () {9
      axios.get(this.$urlServer + 'productControllers/listProduct.php', {
        params: {
            resultId: this.idResult
        }
      }).then((dataFront) => {
        this.products = dataFront.data
      })
    },
    routeActivity (val, code, parameter) {
        this.getProduct(val, code, parameter)
        this.$router.push('/activity')
    },
    routeIndicator (val, code, parameter) {
        this.getProduct(val, code, parameter)
        this.$router.push('/indicator')
    },
    editProduct (id, code, name) {
      this.idProduct = id
      this.codeProduct = code
      this.nameProduct = name
      this.showEditProduct = true
    },
    deleteProduct (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this product ?' + '\n' + 'Not that product deletion includes deletion of all activities and indicators related',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'productControllers/deleteProduct.php', {
              params: {
                productId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Product (output) successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listProducts()
            })
        })
    }
  },

  components: {
    'add-product': require('components/product/AddProduct.vue').default,
    'edit-product': require('components/product/EditProduct.vue').default
  }
}
</script>
