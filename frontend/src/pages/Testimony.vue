<template>
    <q-page class="q-pa-sm">
        <q-layout view="hHh Lpr lff" container style="height: 700px" class="shadow-2 rounded-borders">
            <q-header elevated class="bg-grey-3">
                <q-toolbar>
                <q-toolbar-title class="text-primary">Testimonies of the project {{ this.codeProject }} beneficiaries </q-toolbar-title>
                </q-toolbar>
            </q-header>
            <q-page-container>
                <q-page padding>
                    <div class="q-pa-md row items-start q-gutter-md">
                        <q-card class="my-card" style="overflow: scroll; height: 300px;" v-for="t in testimonials" :key="t.value" v-if="t.Projectid==idProject" flat bordered>
                            <q-item>
                                <q-item-section avatar>
                                <q-avatar>
                                    <q-icon v-if="t.Type=='Success History'" name="favorite" size="36px" color="red"></q-icon>
                                    <img v-if="t.Type=='Complaint'" src="https://cdn.quasar.dev/img/boy-avatar.png" />
                                    <q-icon v-if="t.Type=='Lesson Learned' || t.Type=='Recommendation' || t.Type=='Other'" name="note" size="36px" color="light-blue"></q-icon>
                                </q-avatar>
                                </q-item-section>

                                <q-item-section>
                                <div class="text-overline text-bold">{{t.Type}} in {{t.Project}}</div>
                                <q-item-label caption>
                                    Repported by {{t.Performer}} on {{ t.Date }}
                                </q-item-label>
                                </q-item-section>
                                <q-item-section side>
                                    <div class="col-auto">
                                        <q-btn color="grey-7" round flat icon="more_vert">
                                        <q-menu cover auto-close>
                                            <q-list>
                                                <q-item clickable v-ripple @click="deleteTestimony(t.value)">
                                                  <q-item-section side>
                                                    <q-icon name="delete" color="negative"></q-icon>
                                                  </q-item-section>
                                                  <q-item-section>Delete testimony</q-item-section>
                                                </q-item>
                                            </q-list>
                                        </q-menu>
                                        </q-btn>
                                    </div>
                                </q-item-section>

                            </q-item>

                            <q-separator />

                            <q-card-section horizontal>
                                <q-card-section v-html="t.Comment">
                                
                                </q-card-section>
                            </q-card-section>

                            <q-separator />

                            <q-card-actions>
                                <q-btn flat dense color="primary" icon="place" class="text-overline">
                                {{t.Province}}, {{t.Area}}
                                </q-btn>
                                <q-space />
                                <div align="right">
                                    <q-btn v-if="t.Typeevidence=='Image'" tag="a" target="_blank" :href="t.Evidence" exact icon="image" color="negative" outline label="Show evidence" no-caps :title="t.FileName"></q-btn>
                                    <q-btn v-if="t.Typeevidence=='Video'" tag="a" target="_blank" :href="t.Evidence" exact icon="live_tv" color="negative" outline label="Show evidence" no-caps :title="t.FileName"></q-btn>
                                    <q-btn v-if="t.Typeevidence=='Audio'" tag="a" target="_blank" :href="t.Evidence" exact icon="live_tv" color="negative" outline label="Show evidence" no-caps :title="t.FileName"></q-btn>
                                    <q-btn v-if="t.Typeevidence=='Document'" tag="a" target="_blank" :href="t.Evidence" exact icon="attach_file" color="negative" outline label="Show evidence" no-caps :title="t.FileName"></q-btn>
                                </div>
                            </q-card-actions>
                        </q-card>
                    </div>
                    <q-dialog v-model="showAddGoal" persistent>
                        <add-goal :idProject="idProject" :codeProject="codeProject"></add-goal>
                    </q-dialog>
                </q-page>
            </q-page-container>
        </q-layout>
    </q-page>
</template>

<script lang="js">
import vue from 'vue'
import axios from 'axios'
import mysession from 'vue-session'
vue.use(mysession)
export default {
    props: {
        idProject: null,
        codeProject: null
    },
  data () {
    return {
        testimonials: [],
        userId: this.$session.get(1),
        username: this.$session.get(2),
        typeUser: this.$session.get(3)
    }
  },
  created () {
    this.listTestimonials()
  },
  methods: {
    listTestimonials() {
      axios.get(this.$urlServer + 'testimonyControllers/listTestimony.php', {
        params: {
            projectId: this.idProject
        }
      }).then((dataFront) => {
        this.testimonials = dataFront.data
      })
    },
    deleteTestimony (id) {
        this.$q.dialog({
            title: 'Confirm Deletion',
            message: 'Do you really want to delete this testimony ?',
            ok: {
                push: true
            },
            cancel: {
                color: 'negative'
            },
            persistent: true
        }).onOk(() => {
            axios.get(this.$urlServer + 'testimonyControllers/deleteTestimony.php', {
              params: {
                testimonyId: id
              }
                
            }).then((dataFront) => {
            this.$q.dialog({
                title: 'Notification',
                message: 'Testimoniy successfully deleted !',
                ok: {
                push: true
                },
                persistent: true
            })
            this.listTestimonials()
            })
        })
    }
  },

  components: {
    'add-goal': require('components/goal/AddGoal.vue').default
  }
}
</script>

<style lang="sass" scoped>
.my-card
  width: 48%
  height: 100%
</style>
