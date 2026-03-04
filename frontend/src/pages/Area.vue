<template>
    <q-page class="q-pa-sm">
        <q-layout view="hHh Lpr lff" container style="height: 700px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                <q-toolbar-title class="text-primary">ZOA AREA OF INTERVENTIONS IN DRC</q-toolbar-title>
                <q-space />
                <q-btn side color="primary" icon-right="place" label="Add new area" no-caps @click="showAddArea = true" />
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page padding class="flex flex-justify row q-gutter-sm">

                    <q-form>
          <div class="row q-mb-sm">
            <q-input
              outlined
              :rules="[myRule]"
              v-model="code"
              ref="code"
              label="Code of activity"
              class="col"
            >
            </q-input>
          </div>
          <div class="row q-mb-sm">
            <q-editor v-model="name" ref="name" min-height="5rem" class="col" placeholder="Designation of the activity" />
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

              <div class="row q-mb-sm">
                <q-input outlined
                  :rules="[myRule]"
                  v-model="budget"
                  type="number"
                  ref="budget"
                  label="Budget"
                  class="col"
                  prefix="$"
                >
                </q-input>
              </div>
          <div align="right">
            <q-btn
              icon="save"
              outline
              @click="addArea"
              label="Save Intervention area"
              color="primary"
              type="submit"
            >
            </q-btn>
          </div>
        </q-form>

                    <q-markup-table flat bordered :grid="$q.screen.xs" separator="cell">
                    <thead class="bg-grey-2">
                      <tr>
                        <th colspan="9">
                          <div class="row no-wrap items-center">
                            <div class="text-h5 q-ml-md">
                              <q-chip>
                                <q-avatar color="red" size="34px" text-color="white"><q-icon name="flag"></q-icon></q-avatar>
                                 <h5 class="text-bold">List of indicators</h5> 
                              </q-chip>
                            </div>
                                        
                          </div>
                        </th>
                      </tr>
                      <tr>
                        <th class="text-left">Designation</th>
                        <th class="text-left">Type</th>
                        <th class="text-left">Modalities</th>
                        <th class="text-left">Data source</th>
                        <th class="text-center">Completion status</th>
                        <th class="text-center">Completion Details</th>
                        <th class="text-right">Actions</th>
                      </tr>
                    </thead>
                      <tbody class="bg-white">
                        <tr v-for="indicator in indicators" :key="indicator.value" :title="indicator.Comment">
                          <td class="text-left">{{ indicator.label }}</td>
                          <td class="text-left">{{ indicator.Type }}</td>
                          <td class="text-left">{{ indicator.Modality }}</td>
                          <td class="text-left">{{ indicator.Datasource }}</td>
                          <td class="text-right">
                            <q-linear-progress size="25px" :value="progress1" color="accent">
                              <div class="absolute-full flex flex-center">
                                <q-badge color="white" text-color="accent" label="45%" />
                              </div>
                            </q-linear-progress>
                          </td>
                          <td class="text-center">
                            <q-btn flat dense icon="bookmark" color="negative" no-caps title="Get details of completion" label="Get reports"></q-btn>
                          </td>
                          <td class="text-center">
                            <q-btn flat dense icon="share" color="accent" title="Assign indicator to implementors"></q-btn>
                              <q-btn flat dense icon="edit" color="primary" title="Edit indicator"></q-btn>
                              <q-btn side flat dense icon="delete" color="negative" title="Delete indicator"></q-btn>
                          </td>
                        </tr>
                        
                      </tbody>

                  </q-markup-table>

                    <q-dialog v-model="showAddArea" persistent>
                        <add-indicator 
                            :idProduct="idProduct" :codeProduct="codeProduct"
                            :idResult="idResult" :codeResult="codeResult">
                        </add-indicator>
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
  data () {
    return {
        showAddArea: false,
        name: null,
        type: null,
        provinceId,
        progress1: 0.45,
        indicators: []
    }
  },
  created () {
    if (this.idProduct !== null) {
        this.listIndicatorsProduct()
    }
    else if (this.idResult !== null) {
        this.listIndicatorsResult()
    }
  },
  methods: {
    listIndicatorsProduct () {
      axios.get(this.$urlServer + 'indicatorControllers/listIndicatorProduct.php', {
        params: {
            productId: this.idProduct
        }
      }).then((dataFront) => {
        this.indicators = dataFront.data
      })
    },
    listIndicatorsResult () {
      axios.get(this.$urlServer + 'indicatorControllers/listIndicatorResult.php', {
        params: {
            resultId: this.idResult
        }
      }).then((dataFront) => {
        this.indicators = dataFront.data
      })
    },
    routeActivity (val, code) {
        this.getActivity(val, code)
        this.$router.push('/activity')
    },
    routeIndicator (val, code) {
        this.getActivity(val, code)
        this.$router.push('/indicator')
    }
  },

  components: {
    'add-indicator': require('components/indicator/AddIndicator.vue').default
  }
}
</script>
