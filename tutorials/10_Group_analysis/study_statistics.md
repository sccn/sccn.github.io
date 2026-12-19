---
layout: default
title: e. STUDY statistics
long_title: e. STUDY statistics
parent: 10. Group analysis
grand_parent: Tutorials 
has_toc: true
---

Study Statistics and Visualization Options
============================================
{: .no_toc }

Statistics are at the core of EEG analysis. Here, we will briefly
review how to use different types of statistics at the group level. For an introduction to robust statistics in EEGLAB, read [the statistics theory](/tutorials/ConceptsGuide/statistics_theory.html) section of the tutorial or watch the series of short videos below. Click on the icon on the top right corner to access the list of videos in the playlist.

<center><iframe width="560" height="315" src="https://www.youtube.com/embed/videoseries?list=PLXc9qfVbMMN3M_CGqAOEIIOKhjTPS9T2n" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe></center>

<details open markdown="block">
  <summary>
    Table of contents
  </summary>
  {: .text-delta }
- TOC
{:toc}
</details>

Channel ERP statistics
--------------
EEGLAB allows users to use either
parametric or non-parametric statistics to compute and estimate the
reliability of these differences within *STUDY* designs. Below we illustrate the use of these options on scalp channel ERPs,
though they apply to all measures and are valid for both scalp channels
and independent component (or other) source activity clusters.

### Load tutorial data and precompute ERPs

For this tutorial we will use the [STERN STUDY](http://sccn.ucsd.edu/eeglab/download/STUDYstern_125hz.zip) (0.9 Gb). Please download the data on your computer. See the [STUDY design](/tutorials/10_Group_analysis/working_with_study_designs.html) section of the tutorial for more information about this dataset.

Use menu item <span style="color: brown">File → Load existing study</span> and select the *stern_3designs.study* file. After loading the data, to review the *STUDY* design, use the <span style="color: brown">Study → Select/Edit study design(s)</span> menu item. See the [STUDY design tutorial](/tutorials/10_Group_analysis/working_with_study_designs.html) for details on how to create these designs.

Before plotting the channel measures, you must precompute
them using the <span style="color: brown">Study → Precompute channel measures</span> menu item, as shown below.
- Select the checkbox *Remove ICA artifactual components pre-tagged in each dataset*
- Select the *ERPs* checkbox
- Press the *...* button next to the *ERPs* parameter box, enter -200 0 as the baseline in the window that opens and press *Ok*. The box then shows `'rmbase',[-200 0]`, as below
- Press *Ok* 

![](/assets/images/study_stats_precompute_2026.png)

### 1-way ANOVA on ERP plots

Select menu item <span style="color: brown">Study → Plot channel measures</span>. Select channel *Oz* in the left column, as shown below.

![](/assets/images/studystats03.png)

First, select a shorter time range for plotting ERPs. Press the *Params* button and enter a time range from -200 ms to 600 ms as shown below. Select the checkbox for plotting the first independent variable values (i.e., conditions) on the same panel. Press *Ok*.

![](/assets/images/studystats04.png)

In the middle of the two lists of channels, click on the
large *STATS* pushbutton. The following graphic interface pops up. 
- Click on the *Compute 1st independent variable statistics* checkbox.
Note that, since there is no second independent variable in this study design, the *Compute 2nd independent variable statistics if any* checkbox has no effect. 
- Select *Use permutation statistics* in the dropdown list for the type of statistics instead of *Parametric statistics*. While parametric
statistics might be adequate for exploring your data, it is better to
use permutation-based statistics to plot final results. 
- Select the False Discovery Rate (FDR) method in the dropdown list to correct for multiple comparisons. 
- Enter *0.05* for the p-value threshold.
- Press *Ok*.

![](/assets/images/studystats05.png)

Then press the *Plot ERPs* button on the left column. The following plot pops up, showing the ERPs for the three types of letter *ignore*, *memorize*, and *probe*. We observe a significant difference from about 450 ms to about 570 ms, indicated by the black bar under the ERP plots. We also observe transient significance in the baseline at about -100 ms.

![](/assets/images/studystats06.png)

Let's try a different method to correct for multiple comparisons. Click on the *STATS* button again:
- Check the checkbox *Use FieldTrip statistics*. 
- Select *montecarlo/permutation* as the type of statistics.
- Select *Use cluster correction (CC)* to correct for multiple comparisons. Refer to the FieldTrip documentation to tune the parameters for the cluster correction (use the defaults for now). 
- Use *0.05* for the statistics threshold. 
- Press *Ok*.

![](/assets/images/studystats07.png)

Then press the *Plot ERPs* button again on the left column. The region of significance is similar to the previous FDR correction for multiple comparisons method, although the transient statistical difference in the baseline has disappeared.

![](/assets/images/studystats08.png)

### 1-way ANOVA on ERP scalp topographies

Now let's perform statistics on scalp topographies. Press again the *Params* button, and select the 150 to 300 ms time range. Select *Plot averaged topography over time* in the bottom panel and press *Ok*.

![](/assets/images/studystats10.png)

Press the *STATS* button and select permutation statistics with FDR correction for multiple comparisons as shown below.

![](/assets/images/studystats11.png)

Now press the *Sel. all* button in the left column to select all channels. Then press the *Plot ERPs* button. The following plot pops up. This plot shows scalp topographies from 150 ms to 300 ms for the different conditions, and the channels where the conditions differ significantly (red dots, extreme right). The difference, in this case, seems driven by the probe condition. In the following section, we will look at the difference between the *ignore* and *memorize* letters.

![](/assets/images/study_stats_1way_topo_2026.png)

### 2-way ANOVA

Let's select the third design in the *STUDY* plotting interface as shown below (dropdown list in the upper part of the GUI). This design compares the *ignore* and *memorize* conditions under different memory loads (from 0 to 5). The [STUDY design](/tutorials/10_Group_analysis/working_with_study_designs.html) section of the tutorial describes how this design was created. Select also the *Oz* channel.

![](/assets/images/studystats15.png)

Now press the *Params* button and change the plotting time range to -200 ms to 600 ms as shown below. Uncheck the checkbox to *Plot first variable on the same panel* and check the checkbox to *Plot second variable on the same panel*. Make also sure to select the option to *Plot channels individually*. Press *Ok*.

![](/assets/images/studystats16.png)

Variables are plotted on the same panel only when no statistics are computed. Press the *STATS* button, uncheck *Compute 1st independent variable statistics if any* and press *Ok*. Then press the *Plot ERPs* button. The plot below pops up.

![](/assets/images/studystats17.png)

We will study statistics of scalp topographies in the 150 ms to 300 ms range. To do so, press the *Params* button and enter a time range from 150 ms to 300 ms as shown below. Make also sure to select the option to *Plot averaged topography over time*. You may or may not uncheck the checkbox to *Plot second variable on the same panel* (this has no consequences since scalp topographies for different conditions cannot be plotted on the same panel). Press *Ok*.

![](/assets/images/studystats18.png)

Press the *STATS* button and select both independent variables as shown below. Select permutation statistics with no correction for multiple comparisons. Press *Ok*.

![](/assets/images/studystats19.png)

Press the *Plot ERPs* button again. The following plot pops up and shows an array of 2 x 6 scalp topographies for the 2 x 6 design (2 conditions *ignore* and *memorize* times 6 memory loads, from 0 to 5). The scalp map on the bottom shows the channels where conditions (*ignore* vs. *memorize*) differ significantly (red dots). The scalp map on the right shows the same for memory loads. The scalp map in the bottom right corner shows it for the ANOVA interaction term between conditions and memory loads. We observe a statistical trend for the memory load, meaning that memory load may lead to different scalp topographies in the time range of interest. The main effect of each variable is computed across the rows (conditions) and across the columns (memory loads) of the figure. The load variable statistics is an ANOVA across 6 different loads. By contrast, the condition variable compares two conditions.

![](/assets/images/study_stats_2way_topo_2026.png)

We now select the *STATS* button again and check the *FDR* correction for multiple comparisons checkbox (not shown). Press the *Plot ERPs* button again. As shown below, no channel is significant anymore (no red dots).

![](/assets/images/study_stats_2way_topo_fdr_2026.png)

Let's try the cluster method to correct for multiple comparisons. Press the *STATS* button again. Check the checkbox to compute statistics only on the first variable (FieldTrip cannot perform 2-way ANOVAs, only 1-way ANOVAs) and check the checkbox *Use FieldTrip statistics*. Select *Montecarlo/permutation* as the type of statistics and *Use cluster correction (CC)* method to correct for multiple comparisons. Press *Ok*.

![](/assets/images/studystats23.png)

Press the *Plot ERPs* button. The following plot appears. The difference between the *ignore* and *memorize* conditions is not significant (no red dots).

![](/assets/images/study_stats_2way_topo_cluster_2026.png)

To look at the marginal statistics, select the *STATS* button and check the checkbox to compute marginal statistics (only the upper panel of the GUI is shown below).

![](/assets/images/studystats25.png)

Then press the *Plot ERPs* button again. We see that the *ignore* and *memorize* conditions differ at memory loads 0, 1, and 2 (at load 2, the result may change from one run to the next, since the cluster method uses random permutations).

![](/assets/images/study_stats_2way_topo_marginal_2026.png)

Note that the analysis above is preliminary at best. The difference between conditions is not significant overall, and it only shows up at low memory loads when looking at marginal statistics, which indicates a weak effect. You may retrieve the p-values from the command line, as explained in the [group analysis scripting tutorial](/tutorials/11_Scripting/command_line_study_functions.html).

In general, we advise focusing on reporting unambiguous results (significance below 0.005 after correction for multiple comparisons).

Statistics on spectra, ITC, and ERSP
-------------------------------

The graphic interfaces for both power spectral and ERSP/ITC measures are
similar to those used for ERPs and need not be described in detail. Statistics options, selected in the statistics graphic interface (*STATS* button), apply to all measures. You
may refer to the relevant function help messages for more detail. 

ICA component cluster statistics
----
The same methods for statistical comparison apply to both groups of data channels and component clusters. 

The plotting interface is virtually identical for channels and ICA component clusters. In the channel plotting interface, the left column is used to plot grand averages, and the right column to plot individual subjects. Similarly, for clusters, the left column plots ICA clusters, and the right column plots individual components.

General Linear Modelling using LIMO
----
For more complex statistical designs, one must use the LIMO plugin. The [LIMO toolbox](https://limo-eeg-toolbox.github.io/limo_meeg/) allows you to use general linear modeling approaches on an arbitrarily large number of categorical and continuous variables. For more information, refer to the [LIMO plugin documentation](https://github.com/LIMO-EEG-Toolbox/limo_meeg/wiki) and the [LIMO tutorial video series](https://www.youtube.com/embed/videoseries?list=PLXc9qfVbMMN2Vrzte9ul3nrrG8AgB5OkU).

Single-subject statistics
----
When a *STUDY* only contains data from a single subject, you may also compute single-subject statistics. Below, we illustrate the process using ERPs, but we would use a similar procedure on other measures, including *spectra*, *ERP-image*, *ERSP*, and *ITC*.

In this section of the tutorial, we will use the [5-subject experiment](http://sccn.ucsd.edu/eeglab/download/STUDY5subjects.zip) (450Mb), although we will only use one of the five subjects. See the [STUDY creation tutorial](/tutorials/10_Group_analysis/study_creation.html) for more information on this data. 

Restart EEGLAB. After uncompressing the data archive, load the two datasets for subject two (s02) using the <span style="color: brown">File → Load existing dataset</span> menu item. When several datasets are in the same folder, they may be selected and loaded in EEGLAB simultaneously, as shown below.

![](/assets/images/multisub1.png)

Then use the <span style="color: brown">File → Create study → Using all loaded datasets</span> menu item. The GUI below pops up. Press *Ok*.

![](/assets/images/singlestat1.png)

Select the <span style="color: brown">Study → Precompute channel measures</span> menu item. The GUI below pops up. Select the checkbox to *Remove ICA artifactual components pre-tagged in each dataset*. Select the *ERPs* checkbox, press the *...* button next to it and enter -200 0 for the baseline, as shown below. Press *Ok*.

![](/assets/images/study_single_subject_precompute_2026.png)

Next, select the <span style="color: brown">Study → Plot channel measures</span> menu item. The GUI below appears. Select channel *Oz* in the left column.

![](/assets/images/singlestat3.png)

Now, press the *Params* button next to the *Plot ERPs* button. Enter -200 ms to 1000 ms for the time range. Check the checkbox *Plot first variable on the same panel*. Press *Ok*.

![](/assets/images/singlestat4.png)

Press the *STATS* button. Check the checkboxes *Compute 1st independent variable statistics if any* and *Use single trials for statistics*. Select *Use FDR correction* for the correction for multiple comparisons method. Enter *0.01* for the p-value threshold, as shown below. Press *Ok*.

![](/assets/images/singlestat5.png)

Now, click on the *Plot ERPs* button. The ERP for both conditions is shown with regions of significance indicated by black rectangles. We observe a typical N400 effect, with ERPs differing between the semantic conditions at about 400 ms after stimuli presentation.

![](/assets/images/singlestat6.png)

The use of single trials is not restricted to single-subject statistics. When multiple subjects are present, trials may be pooled for all subjects. However, we do not recommend using this option for more than one subject because it alters the null hypothesis. 

When performing statistics on a single subject, the null hypothesis pertains to the trials of this subject. When performing statistics on multiple subjects, the null hypothesis relates to the population of subjects. Using single-trials statistics with multiple subjects would mean that the null hypothesis pertains to the trials of the selected subjects (and not the population of subjects), which greatly limits the data interpretation.

The [LIMO plugin](https://github.com/LIMO-EEG-Toolbox/limo_meeg/wiki) also allows performing single-subject statistics in EEGLAB.
