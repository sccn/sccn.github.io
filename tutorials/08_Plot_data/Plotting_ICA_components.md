---
layout: default
title: e. ICA components
long_title: e. ICA components
parent: 8. Plot data
grand_parent: Tutorials
---
Plotting ICA components
================================
{: .no_toc }

We use ICA to remove/subtract [artifacts](/tutorials/06_RejectArtifacts/RunICA.html). ICA may also be used to find brain sources. In this section of the tutorial, we will assess which components contribute the most to the data.

<details open markdown="block">
  <summary>
    Table of contents
  </summary>
  {: .text-delta }
- TOC
{:toc}
</details>


Component spectra contribution
-----------------------------------

We use here the tutorial dataset as it was after extracting data epochs. Select the <span style="color: brown">File → load existing dataset</span> menu item and select the tutorial file "eeglab_data_epochs_ica.set" located in the "sample_data" folder of EEGLAB. Then press *Open*.

![Image:Pop_loadset2.png](/assets/images/Pop_loadset2.png)

It is of interest to see which components contribute most strongly to
which frequencies in the data. To do so, select <span style="color: brown">Plot → Component spectra and maps</span>. 
This calls the [pop_spectopo.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_spectopo.m) function.

The first input is the epoch time range to
consider. The fourth input is the percentage of the data to sample at random
(smaller percentages speeding the computation, larger percentages being
more definitive). Since our EEG dataset is fairly small, we choose to
change this value to *100* (= all of the data). We will then visualize
which components contribute the most at 10 Hz, entering *10* in the
*Frequency (Hz) to analyze* text box. We want to scan all components, so use the
default in *Components to include in the analysis*. Press *Ok*.



![](/assets/images/ica_spectopo_window_2026.png)



The [spectopo.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=spectopo.m) window (below) appears.


![](/assets/images/ica_spectopo_fig_2026.png)



In the previous window, we plotted the spectra of each component.
 
A more
accurate strategy is to plot the data signal
minus the component activity and estimate the decrease in power in
comparison to the original signal at one channel - it is also possible to
do this for all channels, but it requires to compute the spectrum of the
projection of each component at each channel which is computationally
intensive. 

To do so, go back to the previous interactive window:
 - Choose explicitly to plot component's contribution at channel *27* (POz) where
power appears to be maximum at *10* Hz using the *Electrode number to
analyze ...:* field, 
- Uncheck the checkbox *\[Checked\] Compute comp
spectra...*. 
- Set percent to *100* as before.
- Display *6*
component maps instead of 5 (default) (note that all component spectra
will be shown) 
- Set the maximum frequency to be plotted at
*30* Hz using the *Plotting frequency range* option in the bottom panel
(below). 
- Press *Ok* when done.


![](/assets/images/ica_spectopo_window_poz_2026.png)



The [spectopo.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=spectopo.m) figure appears (as below).


![](/assets/images/ica_spectopo_fig_poz_2026.png)




The following text is displayed on the MATLAB command line:

```matlab
    Component 1 percent variance accounted for:   4.80
    Component 2 percent variance accounted for:   4.12
    Component 3 percent variance accounted for:  -0.07
    Component 4 percent variance accounted for:   9.38
    Component 5 percent variance accounted for:  21.46
    Component 6 percent variance accounted for:   3.78
    Component 7 percent variance accounted for:  13.50
    Component 8 percent variance accounted for:   1.72
    Component 9 percent variance accounted for:   6.51
    Component 10 percent variance accounted for:  50.26
    Component 11 percent variance accounted for:   0.58
    ....
```

*"Percent variance accounted for"* (pvaf) compares the variance of the data
*minus* the (back-projected) component to the variance of the whole data.
Thus, if one component accounts for all the data, the data minus the
component back-projection will be 0, and pvaf will be 100%.
If the component has zero variance, it accounts for none of the data, and pvaf =
0%. 
Pvaf may be negative (meaning: "If you remove this
component, spectral power actually gets larger, not smaller!"), as for component 3 above. Pvaf can never be larger than 100%. 
According to
the variance accounted for output above, component 10 accounts for more
than 50% of power at 10 Hz for channel POz. Note: A channel number has
to be entered or component contributions will not be computed.

Component ERP contributions
------------------------------------
After seeing which components contribute to frequency bands of interest,
it is interesting to look at which components contribute the most to the
ERP.
 
The first step is to visualize component ERPs. To Plot component ERPs,
select <span style="color: brown">Plot → Component ERPs → In rectangular array</span>, which calls the [pop_plotdata.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_plotdata.m) function. Then
press *Ok*.

![](/assets/images/ica_plotdata_window_2026.png)

The [pop_plotdata.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_plotdata.m) window below pops up, showing the average ERP
for all 32 components.

![](/assets/images/ica_plotdata_fig_2026.png)

Click on the component-1 trace (above) to plot this trace in a new window
(as below).


![](/assets/images/ica_plotdata_comp1_2026.png)

To plot the contribution of component ERPs to the data ERP, select
<span style="color: brown">Plot → Component ERPs → with component maps</span>,
which calls the [pop_envtopo.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_envtopo.m) function. 
Simply press *Ok* to plot the 7
components that contribute the most to the dataset's average ERP.
Note that artifactual components can be subtracted from the data before
plotting the ERP using the *Component numbers to remove from data before plotting* edit
box. Press *Ok*.


![475](/assets/images/ica_envtopo_window_2026.png)




In the [pop_envtopo.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_envtopo.m) plot (below), the thick black line
indicates the data envelope (i.e., minimum and maximum of all channels at
every time point), and the colored lines show the component ERPs.


![375](/assets/images/ica_envtopo_fig_2026.png)



The picture above looks messy, so again call the [pop_envtopo.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_envtopo.m) 
window and rank the component contributions in the time range from *200* ms to *500* ms
post-stimulus (second edit box), as indicated below.


![475](/assets/images/ica_envtopo_window_200_500_2026.png)



We can see (below) that near 400 ms component 1 contributes most
strongly to the ERP.


![375](/assets/images/ica_envtopo_fig_200_500_2026.png)




On the command line, the function also prints the maximum mean power of the
back-projection of each component in this time range, and the percent of the 
power accounted for (*ppaf*) by the plotted components together:

    IC1 maximum mean power of back-projection: 138.723
    IC2 maximum mean power of back-projection: 8.46618
    IC3 maximum mean power of back-projection: 0.6743
    ...
    Summed component 'ppaf' in interval [203.125  500] ms: 87.11%



Component ERP-image
----------------------------

To plot ERP-image figures for component activations, select
<span style="color: brown">Plot → Component ERP image</span> 
(calling the [pop_erpimage.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_erpimage.m) function). 

This function works the same as the one we used
for plotting channel ERP images, but instead of visualizing activity at
one electrode, the function here plots the activation of one component.

Copy the parameters in the interactive window to sort trials
by phase near 10 Hz (9 to 11 Hz) in a window centered at -150 ms, to image reaction time, power and
Inter-Trial Coherence (see the channel [ERP image tutorial](/tutorials/08_Plot_data/Plotting_ERP_images.html) for more
information).

![](/assets/images/ica_erpimage_window_2026.png)


For component 10 shown below, we observe in the [pop_erpimage.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_erpimage.m) figure
that phase at the analysis frequency (9Hz to 11Hz) is evenly distributed
in the time window -300 to 0 ms (as indicated by the bottom trace
showing the inter-trial coherence (ITC) or phase-locking factor). 
This
component accounts for much of the EEG power at 10 Hz, but for little if
any of the average ERP.
 Overall, the mean power at the analysis frequency
does not change much across time (middle blue trace), and the phase at the
analysis frequency is only weakly reset by the stimulus (the bottom blue trace rises a little 
above the non-significant region between about 230 and 400 ms).
Here again, the blue-shaded regions indicate non-significant regions.

![](/assets/images/ica_erpimage_comp10_2026.png)


Note that the scale and polarity information is distributed in the ICA
decomposition (*not* lost!) between the projection weights (column of
the inverse weight matrix, *EEG.icawinv*) and rows of the component
activations matrix (*EEG.icaact*), the absolute amplitude and polarity
of component activations are meaningless and the activations have no
unit of measure (though they are *proportional to* microvolt). 
To recover the absolute value and polarity of activity accounted for by one
or more components at a given channel, image the back-projection of the
component activation(s) at that channel:
- Go back to the previous ERP-image window
- Use the same parameters 
- Set *Project to channel \#* to 27

Note that the ERP is reversed in polarity and that the
power's unit has changed.

![](/assets/images/ica_erpimage_comp10_poz_2026.png)

In the next section, we show how to use EEGLAB to perform and visualize
time/frequency decompositions of independent
component activations.

Component time/frequency transforms
-----------------------------------------------

It is potentially more interesting to look at time-frequency decompositions of component activations than at time-frequency decompositions of channel activities since some independent components may directly index one brain EEG source activity, whereas channel activities sum potentials volume-conducted from different parts of the brain.

To plot a component time-frequency transform, we select <span style="color: brown">Plot → Component time-frequency</span> 
(calling the [pop_newtimef.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_newtimef.m) function) then:
- Enter *1* for the *Component number* to plot
- And *.05* for the *Bootstrap significance level* and check the *FDR correct* checkbox to  correct for multiple comparisons using the False Discovery Rate method 
- Again, we press *Ok*

Note: [pop_newtimef.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_newtimef.m) decompositions using FFTs allow
computation of lower frequencies than wavelets since they compute as
low as one cycle per window, whereas the wavelet method uses a fixed
number of cycles (default 3) for each frequency.


![](/assets/images/ica_newtimef_comp1_2026.png)

The following [pop_newtimef.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_newtimef.m) window appears. 

![](/assets/images/newtimef_comp2.png)

The ITC image (*lower
panel*) shows no significant effect. The ERSP image
(*upper panel*) shows that the 4 to 6Hz and 
12 to 18Hz power increase, and then later 4 to 6Hz power increase. 

Component head plots
---------------
When using [ICA to remove/subtract artifacts](/tutorials/06_RejectArtifacts/RunICA.html), we have plotted 2-D component scalp maps with menu item <span style="color: brown">Plot → Component maps → In 2-D</span>.

Using EEGLAB, you may also plot a 3-D head plot of a component
topography by selecting <span style="color: brown">Plot → Component maps → In
3-D</span>. This calls the [pop_headplot.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_headplot.m) function. The function may
automatically use the spline file you have generated when plotting ERP
3-D scalp maps. Select components *1, 2, 3, 4, 5* (below), set the *headplot options* to " 'view', [0 90] " and press *Ok*.


![](/assets/images/ica_headplot_window_2026.png)


The [pop_headplot.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_headplot.m) window below appears. You may use the
MATLAB rotate 3-D option to rotate these headplots. Else,
enter a different *view* angle in the window above.


![](/assets/images/ica_headplot_fig_2026.png)

For more information on this interface and how to perform
coregistration between electrodes and head models, see the [Plotting ERP Data in
3-D](/tutorials/08_Plot_data/Data_Averaging.html).

Next steps
----------------------------------

This tutorial only gives a rough idea of the utility of EEGLAB for processing single-trial and averaged EEG or other electrophysiological data. The analyses of the sample dataset(s) presented here are by no way definitive. One should carefully examine each independent component's activity and scalp map noting its dynamics and its relationship to behavior and other component activities to begin to understand its role and possible biological function.

Further questions may be more important: How are the activations of
pairs of maximally independent components inter-related? How do their
relationships evolve across time or change across conditions? Are
independent components of different subjects related, and if so, how? EEGLAB group analysis tools provide a suitable environment for exploring these and other questions
about brain dynamics, both for [single-subject](/tutorials/10_Group_analysis/study_statistics.html#single-subject-statistics) and for [groups of subjects](/tutorials/10_Group_analysis/).