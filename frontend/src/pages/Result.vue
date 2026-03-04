<template>
    <q-page class="q-pa-sm">
        <q-layout view="hHh Lpr lff" container style="height: 700px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                <q-toolbar-title class="text-dark">{{ this.codeGoal }}: PANEL OF RESULTS (OUTCOMES)</q-toolbar-title>
                <q-space />
                <q-btn outline dense label="Add new result" icon="add" color="primary" @click="showAddResult = true"></q-btn>
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page padding>
                    <q-markup-table flat bordered separator="cell">
                        <thead class="bg-grey-1">
                            <tr>
                                <th class="text-left">Code & Designation</th>
                                <th class="text-center">Indicators panel</th>
                                <th class="text-center">Products (Outputs)</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr v-for="result in results" :key="result.value">
                            <td class="text-left row">
                                <div side>{{ result.label }} ~</div>
                                <div v-html="result.Name"></div>
                            </td>

                            <td class="text-center">
                                <q-btn title="Show indicators of this outcome" icon="flag" dense color="white" text-color="accent" label="Set Indicators" @click="routeIndicator(result.value, result.label, 'Result')">
                                </q-btn>
                            </td>
                            <td class="text-center">
                                <q-btn icon="output" dense color="white" @click="routeProduct(result.value, result.label, 'Result')" text-color="teal" label="Set Products">
                                </q-btn>
                            </td>
                            <td class="text-center">
                                <q-btn @click="editResult(result.value, result.label, result.Name)" flat dense icon="edit" color="primary" title="Edit this result"></q-btn>
                                <q-btn @click="deleteResult(result.value)" side flat dense icon="delete" color="negative" title="Delete this result"></q-btn>
                            </td>
                        </tr>
                        <q-separator></q-separator>
                        </tbody>
                    </q-markup-table>
                    <q-dialog v-model="showAddResult" persistent>
                        <add-result :idGoal="idGoal" :codeGoal="codeGoal"></add-result>
                    </q-dialog>
                    <q-dialog v-model="showEditResult" persistent>
                        <edit-result :idResult="idResult" :codeResult="codeResult" :nameResult="nameResult"></edit-result>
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
        getResult: null,
        idGoal: null,
        codeGoal: null
    },
  data () {
    return {
        showAddResult: false,
        results: [],
        idResult: null,
        codeResult: null,
        nameResult: null

    }
  },
  created () {
    this.listResults()
  },
  methods: {
    listResults () {
      axios.get(this.$urlServer + 'resultControllers/listResult.php', {
        params: {
            goalId: this.idGoal
        }
      }).then((dataFront) => {
        this.results = dataFront.data
      })
    },
    routeProduct (val, code, parameter) {
        this.getResult(val, code, parameter)
        this.$router.push('/product')
    },
    routeIndicator (val, code, parameter) {
        this.getResult(val, code, parameter)
        this.$router.push('/indicator')
    },
    editResult (id, code, name) {
      this.idResult = id
      this.codeResult = code
      this.nameResult = name
      this.showEditResult = true
    },
    deleteResult (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this result ?' + '\n' + 'Not that result deletion includes deletion of all products and indicators related',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'resultControllers/deleteResult.php', {
              params: {
                resultId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Result (outcome) successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listResults()
            })
        })
    }
  },

  components: {
    'add-result': require('components/result/AddResult.vue').default,
    'edit-result': require('components/result/EditResult.vue').default
  }
}
</script>
