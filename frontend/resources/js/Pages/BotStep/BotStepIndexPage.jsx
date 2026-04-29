import {useState} from "react";
import styled from "styled-components";

import {BotStepTable} from "./BotStepTable.jsx";
import {ModalConfirmationDelete} from "../Components/ModalConfirmationDelete.jsx";
import {BotStepEditModal} from "./BotStepEditModal.jsx";
import {BotStepCreate} from "./BotStepCreate.jsx";

const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})`
`

export function BotStepIndexPage({data, csrfToken}) {
    const [steps, setSteps] = useState(data.data.steps)

    const [deleteStepId, setDeleteStepId] = useState(-1);

    const [editStepId, setEditStepId] = useState(-1);
    const [editStepName, setEditStepName] = useState('');
    const [editStepDescription, setEditStepDescription] = useState('');

    const [createName, setCreateName] = useState('');
    const [createDescription, setCreateDescription] = useState('');

    const [showDeleteModal, setShowDeleteModal] = useState(false);
    const [showEditModal, setShowEditModal] = useState(false);
    const [showCreateModal, setShowCreateModal] = useState(false);

    const pageArguments = {
        'bot': data.botId,
        'funnel': data.funnelId,
        'rule': data.ruleId,
    };

    const sendRequestStoreNewStep = () => {
        fetch(`/bot/${pageArguments.bot}/funnel/${pageArguments.funnel}/rule/${pageArguments.rule}/step`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                name: createName,
                description: createDescription,
            }),
        })
            .then(res => res.json())
            .then(response => {
                if (response.status === 'ok') {
                    pushNewStepInList(response.step.id, response.step.name, response.step.description)
                }
            })
            .catch(err => {
                console.log(err.message)
            })
    };
    const sendRequestUpdateStep = () => {
        fetch(`/bot/${pageArguments.bot}/funnel/${pageArguments.funnel}/rule/${pageArguments.rule}/step/${editStepId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                name: editStepName,
                description: editStepDescription,
            }),
        })
            .then(res => res.json())
            .then(response => {
                if (response.status === 'ok') updateEditedStep(editStepId)
            })
            .catch(err => {
                console.log(err.message)
            })
    };
    const sendRequestDeleteStep = () => {
        closeDeleteModal();
        fetch(`/bot/${pageArguments.bot}/funnel/${pageArguments.funnel}/rule/${pageArguments.rule}/step/${deleteStepId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') removeDeletedStepFromList(deleteStepId);
            })
            .catch(err => {
                console.log(err.message)
            })
    };
    
    
    const fillEditStepModal = (stepId) => {
        steps.map((step, index) => {
            if (step.id === stepId) {
                setEditStepId(stepId);
                setEditStepName(step.name);
                setEditStepDescription(step.description);
            }
        })
        setShowEditModal(true)
    }
    const updateEditedStep = (editStepId) => {
        data.data.steps.forEach(function (item, index) {
            if (item.id === editStepId) {
                data.data.steps[index].name = editStepName;
                data.data.steps[index].description = editStepDescription;
            }
        });

        setSteps(data.data.steps)
        closeEditModal();
    };
    const requestDeletionStep = (stepId) => {
        setDeleteStepId(stepId);
        setShowDeleteModal(true);
    };
    const removeDeletedStepFromList = (deletedStep) => {
        data.data.steps = data.data.steps.filter(function (item) {
            return item.id !== deletedStep;
        });

        setSteps(data.data.steps)
    };
    const pushNewStepInList = (id, name, description) => {
        data.data.steps.push({
            id: id,
            name: name,
            description: description
        })
        setSteps(data.data.steps)
        setCreateName('');
        setCreateDescription('');
        closeCreateModal();
    };

    const closeCreateModal = () => setShowCreateModal(false);
    const closeEditModal = () => setShowEditModal(false);
    const closeDeleteModal = () => setShowDeleteModal(false);


    return <>
        <BotStepTable steps={steps} deleteStep={requestDeletionStep} editStep={fillEditStepModal} linkArgument={pageArguments}/>
        <ModalConfirmationDelete
            showModal={showDeleteModal}
            closeModal={closeDeleteModal}
            confirmationDelete={sendRequestDeleteStep}
        />
        <BotStepEditModal showModal={showEditModal}
                          closeModal={closeEditModal}
                          saveEditedStep={sendRequestUpdateStep}
                          setStepName={setEditStepName}
                          setStepDescription={setEditStepDescription}
                          name={editStepName}
                          description={editStepDescription}

        />
        <BotStepCreate showModal={showCreateModal} closeModal={closeCreateModal}
                       setCreateName={setCreateName} setCreateDescription={setCreateDescription}
                       storeNewStep={sendRequestStoreNewStep} />
        <FooterButtonBlock>
            <button className="btn btn-info btn-sm" onClick={e => setShowCreateModal(true)}>Добавить новый шаг</button>
        </FooterButtonBlock>
    </>;
}